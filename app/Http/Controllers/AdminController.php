<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Filiere;
use App\Models\Memoir;
use App\Models\StudentRegistry;
use App\Models\User;
use App\Services\MemoirReferenceGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'utilisateurs');
        abort_unless(in_array($tab, ['utilisateurs', 'filieres', 'annees', 'statistiques', 'matricules'], true), 404);

        $stats = [
            'Mémoires' => Memoir::count(),
            'Comptes actifs' => User::where('is_active', true)->count(),
            'Matricules importés' => StudentRegistry::count(),
            'Taux de validation' => (Memoir::count()
                ? round(Memoir::where('status', 'valide')->count() / Memoir::count() * 100)
                : 0).'%',
        ];
        $userQuery = User::with('filiere')->orderBy('name');
        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $userQuery->where(fn ($query) => $query
                ->where('name', 'like', '%'.$term.'%')
                ->orWhere('email', 'like', '%'.$term.'%')
                ->orWhere('matricule', 'like', '%'.$term.'%'));
        }
        $users = (clone $userQuery)
            ->where('role', 'etudiant')
            ->paginate(20, ['*'], 'students_page')
            ->withQueryString();
        $validators = (clone $userQuery)
            ->where('role', 'bibliothecaire')
            ->paginate(20, ['*'], 'validators_page')
            ->withQueryString();
        $administrators = (clone $userQuery)
            ->where('role', 'admin')
            ->paginate(20, ['*'], 'admins_page')
            ->withQueryString();
        $filieres = Filiere::withCount('memoirs')->orderBy('name')->get();
        $years = AcademicYear::withCount('memoirs')->orderByDesc('label')->get();
        $recentStudents = StudentRegistry::latest('updated_at')->take(10)->get();
        $topMemoirs = Memoir::published()->with('author')->orderByDesc('reads_count')->take(5)->get();
        $byFiliere = Filiere::withCount(['memoirs' => fn ($query) => $query->published()])->get();

        return view('admin.index', compact('tab', 'stats', 'users', 'validators', 'administrators', 'filieres', 'years', 'recentStudents', 'topMemoirs', 'byFiliere'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create([
            ...$data,
            'role' => 'bibliothecaire',
            'is_active' => true,
        ]);

        return back()->with('toast', 'Compte bibliothécaire créé.');
    }

    public function updateRole(Request $request, User $user)
    {
        if ($user->role === 'etudiant') {
            throw ValidationException::withMessages([
                'role' => 'Le rôle d’un étudiant ne peut pas être modifié.',
            ]);
        }

        $data = $request->validate(['role' => ['required', 'in:bibliothecaire,admin']]);
        $this->ensureAdminRemains($user, $data['role'] === 'admin');
        $user->update(['role' => $data['role']]);

        return back()->with('toast', 'Rôle mis à jour.');
    }

    public function updateActive(Request $request, User $user)
    {
        $active = $request->boolean('is_active');
        abort_if($user->is($request->user()) && !$active, 422, 'Vous ne pouvez pas désactiver votre propre compte.');

        if (!$active && $user->role === 'admin' && $user->is_active) {
            $this->ensureAdminRemains($user, false);
        }

        $user->update(['is_active' => $active]);

        return back()->with('toast', $active ? 'Compte activé.' : 'Compte désactivé.');
    }

    public function storeFiliere(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255', 'unique:filieres,name']]);
        $slug = Str::slug($data['name']);
        if (Filiere::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['name' => 'Une filière avec un nom équivalent existe déjà.']);
        }

        Filiere::create(['name' => $data['name'], 'slug' => $slug]);

        return back()->with('toast', 'Filière ajoutée.');
    }

    public function updateFiliere(Request $request, Filiere $filiere)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:filieres,name,'.$filiere->id],
        ]);
        $slug = Str::slug($data['name']);
        if (Filiere::where('slug', $slug)->where('id', '!=', $filiere->id)->exists()) {
            throw ValidationException::withMessages(['name' => 'Une filière avec un nom équivalent existe déjà.']);
        }

        $filiere->update(['name' => $data['name'], 'slug' => $slug]);

        return back()->with('toast', 'Filière modifiée.');
    }

    public function destroyFiliere(Filiere $filiere)
    {
        if ($filiere->memoirs()->exists()) {
            throw ValidationException::withMessages([
                'filiere' => 'Cette filière ne peut pas être supprimée tant qu’elle contient des mémoires.',
            ]);
        }

        $filiere->delete();

        return back()->with('toast', 'Filière supprimée.');
    }

    public function storeYear(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:20', 'unique:academic_years,label'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data): void {
            if ($data['is_current'] ?? false) {
                AcademicYear::query()->update(['is_current' => false]);
            }
            AcademicYear::create([
                'label' => $data['label'],
                'is_current' => $data['is_current'] ?? false,
            ]);
        });

        return back()->with('toast', 'Année académique ajoutée.');
    }

    public function updateYear(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:20', 'unique:academic_years,label,'.$academicYear->id],
            'is_current' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $academicYear): void {
            if ($data['is_current'] ?? false) {
                AcademicYear::where('id', '!=', $academicYear->id)->update(['is_current' => false]);
            }
            $academicYear->update([
                'label' => $data['label'],
                'is_current' => $data['is_current'] ?? false,
            ]);
        });

        return back()->with('toast', 'Année académique modifiée.');
    }

    public function destroyYear(AcademicYear $academicYear)
    {
        if ($academicYear->memoirs()->exists()) {
            throw ValidationException::withMessages([
                'year' => 'Cette année ne peut pas être supprimée tant qu’elle contient des mémoires.',
            ]);
        }

        if ($academicYear->is_current) {
            throw ValidationException::withMessages([
                'year' => 'L’année académique en cours ne peut pas être supprimée.',
            ]);
        }

        $academicYear->delete();

        return back()->with('toast', 'Année académique supprimée.');
    }

    public function importRegistry(Request $request)
    {
        $data = $request->validate([
            'registry' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $handle = fopen($data['registry']->getRealPath(), 'rb');
        if ($handle === false) {
            throw ValidationException::withMessages(['registry' => 'Le fichier CSV ne peut pas être lu.']);
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                throw ValidationException::withMessages(['registry' => 'Le fichier CSV est vide.']);
            }
            $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
            rewind($handle);
            $headers = fgetcsv($handle, null, $delimiter, '"', '\\');
            if (!$headers) {
                throw ValidationException::withMessages(['registry' => 'Le fichier CSV est vide.']);
            }

            $headers = array_map(fn ($header) => mb_strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $header))), $headers);
            $aliases = [
                'matricule' => ['matricule'],
                'nom' => ['nom', 'name'],
                'prenoms' => ['prenoms', 'prénoms', 'prenom', 'prénom', 'first_name'],
                'filiere' => ['filiere', 'filière', 'parcours'],
            ];
            $columns = [];
            foreach ($aliases as $key => $names) {
                $index = array_search(true, array_map(fn ($header) => in_array($header, $names, true), $headers), true);
                if ($index !== false) {
                    $columns[$key] = $index;
                }
            }
            if (!isset($columns['matricule'], $columns['nom'], $columns['prenoms'])) {
                throw ValidationException::withMessages([
                    'registry' => 'Le CSV doit contenir les colonnes matricule, nom et prenoms (filiere est facultative).',
                ]);
            }

            $rows = [];
            $line = 1;
            while (($values = fgetcsv($handle, null, $delimiter, '"', '\\')) !== false) {
                $line++;
                if (count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                    continue;
                }

                $matricule = mb_strtoupper(trim((string) ($values[$columns['matricule']] ?? '')));
                $nom = trim((string) ($values[$columns['nom']] ?? ''));
                $prenoms = trim((string) ($values[$columns['prenoms']] ?? ''));
                if (!preg_match('/^(?:\d{8}|ENEAM-\d{4}-\d{4})$/', $matricule) || $nom === '' || $prenoms === '') {
                    throw ValidationException::withMessages([
                        'registry' => "La ligne {$line} contient un matricule, un nom ou des prénoms invalides.",
                    ]);
                }

                $rows[$matricule] = [
                    'matricule' => $matricule,
                    'nom' => mb_substr($nom, 0, 255),
                    'prenoms' => mb_substr($prenoms, 0, 255),
                    'filiere' => isset($columns['filiere']) ? mb_substr(trim((string) ($values[$columns['filiere']] ?? '')), 0, 255) : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (count($rows) > 100000) {
                throw ValidationException::withMessages(['registry' => 'Le fichier dépasse la limite de 100 000 matricules.']);
            }
            if ($rows === []) {
                throw ValidationException::withMessages(['registry' => 'Le CSV ne contient aucun étudiant à importer.']);
            }

            DB::transaction(function () use ($rows): void {
                foreach (array_chunk(array_values($rows), 500) as $chunk) {
                    StudentRegistry::upsert($chunk, ['matricule'], ['nom', 'prenoms', 'filiere', 'updated_at']);
                }
            });
        } finally {
            fclose($handle);
        }

        return back()->with('toast', count($rows).' matricule(s) importé(s) ou actualisé(s).');
    }

    public function createDirectMemoir()
    {
        return view('admin.memoirs.create', [
            'filieres' => Filiere::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('label')->get(),
        ]);
    }

    public function storeDirectMemoir(Request $request, MemoirReferenceGenerator $references)
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['required', 'string', 'min:30', 'max:10000'],
            'keywords' => ['required', 'string', 'max:500'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'supervisor_name' => ['nullable', 'string', 'max:255'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:'.config('memoirs.pdf_max_kb')],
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
                $now = now();
                $memoir = Memoir::create([
                    'reference' => $references->next(),
                    'author_name' => $data['author_name'],
                    'depositor_id' => null,
                    'filiere_id' => $data['filiere_id'],
                    'academic_year_id' => $data['academic_year_id'],
                    'title' => $data['title'],
                    'abstract' => $data['abstract'],
                    'supervisor_name' => $data['supervisor_name'] ?? null,
                    'pdf_path' => $path,
                    'status' => 'valide',
                    'submitted_at' => $now,
                    'validated_at' => $now,
                    'published_at' => $now,
                    'status_changed_by' => $request->user()->id,
                    'status_changed_at' => $now,
                    'download_disabled' => false,
                ]);

                foreach ($keywords as $keyword) {
                    $memoir->keywords()->create(['keyword' => $keyword]);
                }

                return $memoir;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()->route('memoires.show', $memoir)->with('toast', 'Mémoire enregistré et publié directement.');
    }

    private function ensureAdminRemains(User $user, bool $roleWillRemainAdmin): void
    {
        if ($user->role === 'admin' && $user->is_active && !$roleWillRemainAdmin
            && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Le dernier administrateur actif ne peut pas être désactivé ou rétrogradé.',
            ]);
        }
    }
}
