@extends('layouts.shell')
@section('title','Validation – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[1240px] px-4 py-6 md:px-8 md:py-8">
  <h1 class="font-serif text-3xl font-semibold">Validation des dépôts</h1>
  <p class="mt-1 text-sm text-muted">Retrouvez les dossiers par leur numéro de référence et comparez le PDF à l’exemplaire papier.</p>

  <form method="POST" action="{{ route('validation.find') }}" class="mt-6 flex max-w-xl gap-2">
    @csrf
    <label class="sr-only" for="reference">Numéro de référence</label>
    <input id="reference" name="reference" value="{{ old('reference') }}" placeholder="MEM-2026-00001" class="h-11 min-w-0 flex-1 rounded-[8px] border border-line bg-surface px-3 font-mono text-sm">
    <button class="rounded-[8px] bg-navy px-4 text-sm font-medium text-white hover:bg-navy-deep">Rechercher</button>
  </form>
  @error('reference')<p role="alert" class="mt-2 text-sm text-st-rejected">{{ $message }}</p>@enderror

  @php($tabs=['soumis'=>'À vérifier','en_verification'=>'En cours','valide'=>'Validés','rejete'=>'Rejetés'])
  <nav class="mt-7 flex gap-1 overflow-x-auto border-b border-line">
    @foreach($tabs as $key=>$label)
      <a href="{{ route('validation.index',['status'=>$key]) }}" class="-mb-px flex items-center gap-2 border-b-2 px-3 py-3 text-sm {{ $status===$key?'border-gold font-semibold text-ink':'border-transparent text-muted hover:text-ink' }}">{{ $label }}<span class="rounded-full bg-paper px-2 py-0.5 text-xs">{{ $counts->get($key,0) }}</span></a>
    @endforeach
  </nav>
  <form method="GET" action="{{ route('validation.index') }}" class="mt-5 flex gap-2">
    <input type="hidden" name="status" value="{{ $status }}">
    <label class="sr-only" for="q">Recherche</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Référence, titre ou étudiant" class="h-10 w-full max-w-md rounded-[8px] border border-line px-3 text-sm">
    <button class="rounded-[8px] border border-line bg-surface px-4 text-sm font-medium">Filtrer</button>
  </form>

  <div class="mt-5 space-y-3">
    @forelse($memoirs as $memoir)
      <a href="{{ route('validation.show',$memoir) }}" class="block rounded-[12px] border border-line bg-surface p-5 hover:border-navy/30 hover:shadow-rest">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="min-w-0"><p class="font-mono text-xs font-semibold text-navy">{{ $memoir->reference ?? 'Sans référence' }}</p><h2 class="mt-1 truncate font-serif text-lg font-semibold">{{ $memoir->title }}</h2><p class="mt-1 text-sm text-muted">{{ $memoir->depositor?->name ?? $memoir->authorDisplayName() }} · {{ $memoir->filiere->name }} · {{ $memoir->academicYear->label }}</p></div>
          <x-status-badge :status="$memoir->status" />
        </div>
      </a>
    @empty
      <div class="rounded-[12px] border border-dashed border-line bg-surface p-8 text-center text-sm text-muted">Aucun dépôt dans cette catégorie.</div>
    @endforelse
  </div>
  <div class="mt-6">{{ $memoirs->links() }}</div>
</main>
@endsection
