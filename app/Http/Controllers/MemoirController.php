<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Filiere;
use App\Models\Memoir;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemoirController extends Controller
{
    public function landing()
    {
        $recent = Memoir::published()
            ->with(['filiere', 'academicYear'])
            ->latest('published_at')
            ->take(3)
            ->get();

        $stats = [
            'memoirs' => Memoir::published()->count(),
            'filieres' => Filiere::whereHas('memoirs', fn ($query) => $query->published())->count(),
            'reads' => Memoir::published()->sum('reads_count'),
        ];

        return view('landing', compact('recent', 'stats'));
    }

    public function index(Request $request)
    {
        $query = Memoir::published()->with(['filiere', 'academicYear']);

        if (!$request->user() && $request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where('title', 'like', '%'.$term.'%');
        }

        if ($request->filled('filieres')) {
            $query->whereIn('filiere_id', array_filter((array) $request->query('filieres')));
        } elseif ($request->filled('filiere')) {
            $query->where('filiere_id', $request->query('filiere'));
        }

        if ($request->filled('years')) {
            $query->whereHas('academicYear', fn ($year) => $year->whereIn('label', (array) $request->query('years')));
        } elseif ($request->filled('year')) {
            $query->whereHas('academicYear', fn ($year) => $year->where('label', $request->query('year')));
        }

        if (!$request->user()) {
            $memoirs = $query->latest('published_at')->paginate(12)->withQueryString();
            $filieres = Filiere::orderBy('name')->get();
            $years = AcademicYear::orderByDesc('label')->get();

            return view('catalogue.public', compact('memoirs', 'filieres', 'years'));
        }

        $query->with(['author', 'keywords']);

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($search) use ($term): void {
                $search->where('title', 'like', '%'.$term.'%')
                    ->orWhere('author_name', 'like', '%'.$term.'%')
                    ->orWhereHas('author', fn ($author) => $author->where('name', 'like', '%'.$term.'%'))
                    ->orWhereHas('keywords', fn ($keyword) => $keyword->where('keyword', 'like', '%'.$term.'%'));
            });
        }

        if ($request->filled('supervisor')) {
            $query->where('supervisor_name', 'like', '%'.trim((string) $request->query('supervisor')).'%');
        }

        $sort = $request->query('sort', 'recents');
        match ($sort) {
            'lus' => $query->orderByDesc('reads_count'),
            default => $query->latest('published_at'),
        };

        $memoirs = $query->paginate(12)->withQueryString();
        $filieres = Filiere::withCount(['memoirs' => fn ($memoirs) => $memoirs->published()])->orderBy('name')->get();
        $years = AcademicYear::withCount(['memoirs' => fn ($memoirs) => $memoirs->published()])->orderByDesc('label')->get();
        $favIds = $request->user()->favorites()->pluck('memoirs.id')->all();

        return view('catalogue.index', compact('memoirs', 'filieres', 'years', 'favIds', 'sort'));
    }

    public function show(Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide', 404);
        $memoir->load(['author', 'filiere', 'academicYear', 'keywords']);
        $similar = Memoir::published()
            ->where('id', '!=', $memoir->id)
            ->where('filiere_id', $memoir->filiere_id)
            ->with(['author', 'filiere', 'academicYear', 'keywords'])
            ->take(3)
            ->get();
        $isFav = auth()->user()->favorites()->where('memoirs.id', $memoir->id)->exists();

        return view('catalogue.show', compact('memoir', 'similar', 'isFav'));
    }

    public function read(Request $request, Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide', 404);
        abort_unless($memoir->pdf_path && Storage::disk('local')->exists($memoir->pdf_path), 404);

        $history = DB::transaction(function () use ($memoir, $request): ReadingHistory {
            $history = ReadingHistory::where('user_id', $request->user()->id)
                ->where('memoir_id', $memoir->id)
                ->lockForUpdate()
                ->first();

            if (!$history) {
                $memoir->increment('reads_count');
                $history = ReadingHistory::create([
                    'user_id' => $request->user()->id,
                    'memoir_id' => $memoir->id,
                    'last_page' => 1,
                    'total_pages' => max(1, $memoir->pages),
                    'last_read_at' => now(),
                ]);
            } else {
                $history->update(['last_read_at' => now()]);
            }

            return $history;
        });

        return view('catalogue.read', compact('memoir', 'history'));
    }

    public function file(Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide', 404);
        abort_unless($memoir->pdf_path && Storage::disk('local')->exists($memoir->pdf_path), 404);

        return response()->file(Storage::disk('local')->path($memoir->pdf_path), [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="'.Str::slug($memoir->title).'.pdf"',
        ]);
    }

    public function download(Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide' && !$memoir->download_disabled, 404);
        abort_unless($memoir->pdf_path && Storage::disk('local')->exists($memoir->pdf_path), 404);

        return Storage::disk('local')->download($memoir->pdf_path, Str::slug($memoir->title).'.pdf', [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updateReadingProgress(Request $request, Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide', 404);

        $data = $request->validate([
            'page' => ['required', 'integer', 'min:1', 'max:65535'],
            'total_pages' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);
        abort_if($data['page'] > $data['total_pages'], 422);

        ReadingHistory::updateOrCreate(
            ['user_id' => $request->user()->id, 'memoir_id' => $memoir->id],
            ['last_page' => $data['page'], 'total_pages' => $data['total_pages'], 'last_read_at' => now()]
        );

        return response()->noContent();
    }

    public function toggleFavorite(Memoir $memoir)
    {
        abort_unless($memoir->status === 'valide', 404);

        $user = auth()->user();
        $exists = $user->favorites()->where('memoirs.id', $memoir->id)->exists();

        if ($exists) {
            $user->favorites()->detach($memoir->id);
        } else {
            $user->favorites()->attach($memoir->id);
        }

        return back()->with('toast', $exists ? 'Retiré des favoris.' : 'Ajouté aux favoris.');
    }

    public function favoritesHistory()
    {
        $user = auth()->user();
        $favorites = $user->favorites()->published()->with(['author', 'filiere', 'academicYear', 'keywords'])->get();
        $history = ReadingHistory::where('user_id', $user->id)
            ->whereHas('memoir', fn ($memoir) => $memoir->published())
            ->with(['memoir.author', 'memoir.filiere', 'memoir.academicYear', 'memoir.keywords'])
            ->latest('last_read_at')
            ->get();

        return view('catalogue.favorites-history', compact('favorites', 'history'));
    }
}
