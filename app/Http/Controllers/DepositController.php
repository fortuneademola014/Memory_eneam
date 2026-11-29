<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Filiere;
use App\Models\Memoir;
use App\Models\MemoirKeyword;
use App\Models\MemoirNotification;
use App\Services\MemoirReferenceGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $memoirs = Memoir::where('depositor_id', $request->user()->id)
            ->with(['filiere', 'academicYear', 'keywords'])
            ->latest('submitted_at')
            ->paginate(10);

        return view('deposits.index', compact('memoirs'));
    }

    public function create()
    {
        return view('deposits.create', [
            'filieres' => Filiere::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('label')->get(),
        ]);
    }

    public function store(Request $request, MemoirReferenceGenerator $references)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['required', 'string', 'min:30', 'max:10000'],
            'keywords' => ['required', 'string', 'max:500'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'supervisor_name' => ['required', 'string', 'max:255'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:'.config('memoirs.pdf_max_kb')],
            'certify' => ['accepted'],
        ]);

        $keywords = collect(preg_split('/[,;\r\n]+/u', $data['keywords']))
            ->map(fn (string $keyword) => trim($keyword))
            ->filter()
            ->unique(fn (string $keyword) => mb_strtolower($keyword))
            ->values();

        if ($keywords->isEmpty() || $keywords->count() > 12 || $keywords->contains(fn (string $keyword) => mb_strlen($keyword) > 64)) {
            throw ValidationException::withMessages([
                'keywords' => 'Indiquez de 1 à 12 mots-clés, de 64 caractères maximum chacun.',
            ]);
        }

        $path = $data['pdf']->store('memoirs', 'local');

        try {
            $memoir = DB::transaction(function () use ($data, $keywords, $request, $references, $path): Memoir {
                $memoir = Memoir::create([
                    'reference' => $references->next(),
                    'author_id' => $request->user()->id,
                    'depositor_id' => $request->user()->id,
                    'filiere_id' => $data['filiere_id'],
                    'academic_year_id' => $data['academic_year_id'],
                    'title' => $data['title'],
                    'abstract' => $data['abstract'],
                    'supervisor_name' => $data['supervisor_name'],
                    'pdf_path' => $path,
                    'status' => 'soumis',
                    'submitted_at' => now(),
                    'status_changed_at' => now(),
                    'download_disabled' => false,
                ]);

                foreach ($keywords as $keyword) {
                    $memoir->keywords()->create(['keyword' => $keyword]);
                }

                MemoirNotification::create([
                    'user_id' => $request->user()->id,
                    'memoir_id' => $memoir->id,
                    'kind' => 'soumis',
                    'title' => 'Dépôt reçu',
                    'message' => "Votre mémoire « {$memoir->title} » a été enregistré sous la référence {$memoir->reference}.",
                    'action_label' => 'Suivre le dépôt',
                    'action_url' => route('deposits.index'),
                ]);

                return $memoir;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()->route('deposits.confirmation', $memoir)->with('toast', 'Mémoire soumis avec succès.');
    }

    public function confirmation(Request $request, Memoir $memoir)
    {
        abort_unless($memoir->depositor_id === $request->user()->id, 404);

        return view('deposits.confirmation', compact('memoir'));
    }

    public function receipt(Request $request, Memoir $memoir)
    {
        abort_unless($memoir->depositor_id === $request->user()->id && $memoir->reference, 404);

        $memoir->load(['depositor.filiere', 'filiere', 'academicYear']);

        return Pdf::loadView('deposits.receipt', compact('memoir'))
            ->setPaper('a4')
            ->download('recu-'.$memoir->reference.'.pdf');
    }
}
