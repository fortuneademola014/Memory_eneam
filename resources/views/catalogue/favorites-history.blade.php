@extends('layouts.shell')
@section('title','Favoris et historique – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[1200px] px-4 py-6 md:px-8 md:py-8">
  <h1 class="font-serif text-3xl font-semibold">Mes favoris et mon historique</h1>
  <section class="mt-7">
    <h2 class="font-serif text-xl font-semibold">Favoris</h2>
    <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($favorites as $memoir)<x-memoir-card :memoir="$memoir" :favorite="true" />@empty<p class="text-sm text-muted">Vous n’avez pas encore de mémoire favori.</p>@endforelse
    </div>
  </section>
  <section id="historique" class="mt-10">
    <h2 class="font-serif text-xl font-semibold">Historique de lecture</h2>
    <div class="mt-4 divide-y divide-line overflow-hidden rounded-[12px] border border-line bg-surface">
      @forelse($history as $entry)
        <a href="{{ route('memoires.read',$entry->memoir) }}" class="flex items-center justify-between gap-4 p-4 hover:bg-paper"><span class="min-w-0"><span class="block truncate font-medium">{{ $entry->memoir->title }}</span><span class="mt-1 block text-xs text-muted">{{ $entry->memoir->filiere->name }} · {{ $entry->memoir->academicYear->label }}</span></span><span class="shrink-0 text-xs text-muted">Page {{ $entry->last_page }} / {{ $entry->total_pages }}</span></a>
      @empty<p class="p-5 text-sm text-muted">Votre historique de lecture est vide.</p>@endforelse
    </div>
  </section>
</main>
@endsection
