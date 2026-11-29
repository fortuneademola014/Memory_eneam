@extends('layouts.app')
@section('title','Lecture – '.$memoir->title)
@section('body')
<main class="min-h-screen bg-paper text-ink">
  <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-line bg-surface/95 px-3 py-3 backdrop-blur sm:px-5">
    <a href="{{ route('memoires.show',$memoir) }}" class="rounded-full p-2 text-muted hover:bg-paper" aria-label="Retour à la fiche">←</a>
    <div class="min-w-0 flex-1"><h1 class="truncate font-serif text-sm font-semibold">{{ $memoir->title }}</h1><p class="text-xs text-muted">Lecture sécurisée · {{ $memoir->reference ?? '' }}</p></div>
    @if(!$memoir->download_disabled)<a href="{{ route('memoires.download',$memoir) }}" class="rounded-[8px] bg-navy px-3 py-2 text-xs font-medium text-white hover:bg-navy-deep sm:px-4 sm:text-sm">Télécharger</a>@endif
    <a href="{{ route('memoires.show',$memoir) }}" class="rounded-full p-2 text-muted hover:bg-paper" aria-label="Fermer">✕</a>
  </header>

  <section class="mx-auto max-w-[980px] px-3 py-5 sm:px-5" data-pdf-reader data-pdf-url="{{ route('memoires.file',$memoir) }}" data-progress-url="{{ route('memoires.progress',$memoir) }}" data-last-page="{{ $history->last_page }}" data-csrf="{{ csrf_token() }}">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-[10px] border border-line bg-surface p-3">
      <div class="flex items-center gap-2">
        <button type="button" data-previous class="rounded border border-line px-3 py-1.5 text-sm disabled:opacity-40">Précédent</button>
        <label class="flex items-center gap-2 text-sm"><span>Page</span><input data-page-input type="number" min="1" value="{{ $history->last_page }}" class="w-16 rounded border border-line px-2 py-1.5 text-center"></label>
        <span class="text-sm text-muted">/ <span data-total-pages>…</span></span>
        <button type="button" data-next class="rounded border border-line px-3 py-1.5 text-sm disabled:opacity-40">Suivante</button>
      </div>
      <div class="flex items-center gap-2"><button type="button" data-zoom-out aria-label="Réduire le zoom" class="rounded border border-line px-3 py-1.5">−</button><button type="button" data-zoom-in aria-label="Augmenter le zoom" class="rounded border border-line px-3 py-1.5">+</button></div>
    </div>
    <p data-reader-status role="alert" class="hidden mb-4 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected"></p>
    <div class="overflow-x-auto rounded-[8px] border border-line bg-white p-2 text-center shadow-rest sm:p-5"><canvas class="mx-auto max-w-full" aria-label="Page du mémoire"></canvas></div>
    <p class="mt-3 text-center text-xs text-muted">La progression de lecture est enregistrée automatiquement.</p>
  </section>
</main>
@endsection
