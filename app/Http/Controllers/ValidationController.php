<?php

namespace App\Http\Controllers;

use App\Models\Memoir;
use App\Models\MemoirNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class ValidationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'soumis');
        abort_unless(in_array($status, ['soumis', 'en_verification', 'valide', 'rejete'], true), 404);

        $query = Memoir::with(['depositor', 'author', 'filiere', 'academicYear', 'keywords'])
            ->where('status', $status);

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($search) use ($term): void {
                $search->where('reference', 'like', '%'.$term.'%')
                    ->orWhere('title', 'like', '%'.$term.'%')
                    ->orWhereHas('depositor', fn ($user) => $user->where('name', 'like', '%'.$term.'%'));
            });
        }

        $memoirs = $query->latest('submitted_at')->paginate(15)->withQueryString();
        $counts = Memoir::selectRaw('status, count(*) as total')
            ->whereIn('status', ['soumis', 'en_verification', 'valide', 'rejete'])
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('validation.index', compact('memoirs', 'status', 'counts'));
    }

    public function show(Memoir $memoir)
    {
        abort_unless(in_array($memoir->status, ['soumis', 'en_verification'], true), 404);
        $memoir->load(['depositor.filiere', 'author', 'filiere', 'academicYear', 'keywords']);

        return view('validation.show', compact('memoir'));
    }

    public function findByReference(Request $request)
    {
        $data = $request->validate(['reference' => ['required', 'string', 'max:64']]);
        $memoir = Memoir::where('reference', mb_strtoupper(trim($data['reference'])))->first();

        if (!$memoir) {
            return back()->withErrors(['reference' => 'Aucun dépôt ne correspond à ce numéro de référence.']);
        }

        if (in_array($memoir->status, ['soumis', 'en_verification'], true)) {
            return redirect()->route('validation.show', $memoir);
        }

        return redirect()->route('validation.index', [
            'status' => $memoir->status,
            'q' => $memoir->reference,
        ]);
    }

    public function file(Memoir $memoir)
    {
        abort_unless(in_array($memoir->status, ['soumis', 'en_verification'], true), 404);
        abort_unless($memoir->pdf_path && Storage::disk('local')->exists($memoir->pdf_path), 404);

        return response()->file(Storage::disk('local')->path($memoir->pdf_path), [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="'.Str::slug($memoir->title).'.pdf"',
        ]);
    }

    public function start(Request $request, Memoir $memoir)
    {
        DB::transaction(function () use ($memoir, $request): void {
            $locked = Memoir::whereKey($memoir->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'soumis') {
                throw ValidationException::withMessages(['status' => 'Seul un dépôt soumis peut passer en vérification.']);
            }

            $locked->update([
                'status' => 'en_verification',
                'status_changed_by' => $request->user()->id,
                'status_changed_at' => now(),
            ]);

            $this->notifyStudent($locked, 'en_verification', 'Vérification en cours', 'La bibliothèque vérifie votre mémoire.');
        });

        return redirect()->route('validation.show', $memoir)->with('toast', 'Le dépôt est maintenant en cours de vérification.');
    }

    public function decide(Request $request, Memoir $memoir)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:valider,rejeter'],
            'rejection_reason' => ['required_if:decision,rejeter', 'nullable', 'string', 'max:1000'],
            'download_disabled' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($memoir, $request, $data): void {
            $locked = Memoir::whereKey($memoir->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'en_verification') {
                throw ValidationException::withMessages(['status' => 'Seul un dépôt en cours de vérification peut recevoir une décision.']);
            }

            $now = now();
            if ($data['decision'] === 'valider') {
                $locked->update([
                    'status' => 'valide',
                    'validated_at' => $now,
                    'published_at' => $now,
                    'rejection_reason' => null,
                    'download_disabled' => $request->boolean('download_disabled'),
                    'status_changed_by' => $request->user()->id,
                    'status_changed_at' => $now,
                ]);
                $this->notifyStudent(
                    $locked,
                    'valide',
                    'Votre mémoire a été validé',
                    "« {$locked->title} » est désormais publié dans le catalogue.",
                    'Voir le mémoire',
                    route('memoires.show', $locked)
                );
            } else {
                $locked->update([
                    'status' => 'rejete',
                    'rejection_reason' => $data['rejection_reason'],
                    'validated_at' => null,
                    'published_at' => null,
                    'status_changed_by' => $request->user()->id,
                    'status_changed_at' => $now,
                ]);
                $this->notifyStudent(
                    $locked,
                    'rejete',
                    'Dépôt à corriger',
                    "Le dépôt « {$locked->title} » a été rejeté. Motif : {$data['rejection_reason']}",
                    'Voir le motif',
                    route('deposits.index')
                );
            }
        });

        return redirect()->route('validation.index')->with('toast', 'Décision enregistrée.');
    }

    private function notifyStudent(
        Memoir $memoir,
        string $kind,
        string $title,
        string $message,
        ?string $actionLabel = 'Suivre le dépôt',
        ?string $actionUrl = null
    ): void {
        $userId = $memoir->depositor_id ?? $memoir->author_id;
        if (!$userId) {
            return;
        }

        MemoirNotification::create([
            'user_id' => $userId,
            'memoir_id' => $memoir->id,
            'kind' => $kind,
            'title' => $title,
            'message' => $message,
            'action_label' => $actionLabel,
            'action_url' => $actionUrl ?? route('deposits.index'),
        ]);
    }
}
