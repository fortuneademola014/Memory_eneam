@extends('layouts.app')
@section('title','Thèmes des mémoires – Memory ENEAM')
@section('body')
<main class="mx-auto min-h-screen max-w-[1200px] px-4 py-8 md:px-8">
  <header class="flex flex-wrap items-end justify-between gap-4">
    <div><a href="{{ route('landing') }}" class="font-serif text-sm font-medium text-navy hover:underline">← Accueil</a><h1 class="mt-3 font-serif text-3xl font-semibold">Thèmes des mémoires</h1><p class="mt-1 text-sm text-muted">Les visiteurs peuvent parcourir les titres, les filières et les années. Connectez-vous pour consulter les mémoires.</p></div>
    <a href="{{ route('login') }}" class="rounded-[8px] bg-navy px-4 py-2.5 text-sm font-medium text-white hover:bg-navy-deep">Se connecter</a>
  </header>

  <form method="GET" action="{{ route('catalogue') }}" class="mt-7 grid gap-3 rounded-[12px] border border-line bg-surface p-4 sm:grid-cols-2 lg:grid-cols-[minmax(240px,1fr)_220px_180px_auto]">
    <label class="sr-only" for="q">Rechercher un titre</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Rechercher un titre…" class="h-10 rounded-[8px] border border-line px-3 text-sm">
    <label class="sr-only" for="filiere">Filière</label><select id="filiere" name="filiere" class="h-10 rounded-[8px] border border-line px-3 text-sm"><option value="">Toutes les filières</option>@foreach($filieres as $filiere)<option value="{{ $filiere->id }}" @selected(request('filiere')==$filiere->id)>{{ $filiere->name }}</option>@endforeach</select>
    <label class="sr-only" for="year">Année académique</label><select id="year" name="year" class="h-10 rounded-[8px] border border-line px-3 text-sm"><option value="">Toutes les années</option>@foreach($years as $year)<option value="{{ $year->label }}" @selected(request('year')===$year->label)>{{ $year->label }}</option>@endforeach</select>
    <button class="h-10 rounded-[8px] bg-gold px-5 text-sm font-medium text-white hover:bg-gold-deep">Rechercher</button>
  </form>

  <p class="mt-6 text-sm text-muted">{{ $memoirs->total() }} thème(s)</p>
  <div class="mt-3 divide-y divide-line overflow-hidden rounded-[12px] border border-line bg-surface">
    @forelse($memoirs as $memoir)
      <article class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0"><h2 class="font-serif text-lg font-semibold">{{ $memoir->title }}</h2><p class="mt-1 text-sm text-muted">{{ $memoir->filiere->name }} · {{ $memoir->academicYear->label }}</p></div>
        <a href="{{ route('memoires.show', $memoir) }}" class="shrink-0 text-sm font-medium text-navy hover:underline">Se connecter pour consulter</a>
      </article>
    @empty
      <p class="p-8 text-center text-sm text-muted">Aucun thème ne correspond à la recherche.</p>
    @endforelse
  </div>
  <div class="mt-6">{{ $memoirs->links() }}</div>
</main>
@endsection
