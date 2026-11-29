@extends('layouts.app')
@section('title','Memory ENEAM')
@section('body')
<div class="relative min-h-screen bg-paper text-ink">
  <header class="sticky top-0 z-30 border-b border-line bg-surface/95 backdrop-blur">
    <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-2 px-3 py-3 sm:gap-4 sm:px-5 md:px-8">
      <x-brand />
      <div class="flex flex-col items-end gap-1.5">
        <span class="hidden items-center gap-1.5 text-[12px] text-muted sm:flex"><svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>Réservé aux étudiants de l’ENEAM</span>
        <div class="flex items-center gap-2">
          <x-theme-toggle />
          <a href="{{ route('catalogue') }}" class="hidden h-9 items-center rounded-[6px] px-3 text-sm font-medium text-ink/75 hover:bg-navy-soft sm:inline-flex">Catalogue</a>
          @auth
            <a href="{{ route('catalogue') }}" class="inline-flex h-9 items-center rounded-[6px] bg-navy px-3 text-sm font-medium text-white hover:bg-navy-deep">Mon espace</a>
          @else
            <a href="{{ route('login') }}" class="inline-flex h-9 items-center rounded-[6px] px-3 text-sm font-medium hover:bg-navy-soft">Se connecter</a>
            <a href="{{ route('register') }}" class="inline-flex h-9 items-center rounded-[6px] bg-navy px-3 text-sm font-medium text-white hover:bg-navy-deep">Créer un compte</a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  <section class="relative overflow-hidden">
    <div class="relative mx-auto grid max-w-[1120px] items-center gap-10 px-5 py-12 md:px-8 md:py-16 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16">
      <div>
        <p class="mb-4 text-sm font-semibold tracking-wide text-navy">BIBLIOTHÈQUE UNIVERSITAIRE · ENEAM</p>
        <h1 class="max-w-[680px] font-serif text-[38px] font-semibold leading-[1.12] tracking-tight text-ink sm:text-[48px]">Les mémoires et travaux de recherche de l’ENEAM</h1>
        <p class="mt-5 max-w-[620px] text-base leading-relaxed text-ink/75">Retrouvez les travaux académiques déposés auprès de la bibliothèque. Recherchez par sujet, filière, année ou auteur.</p>
        <form action="{{ route('catalogue') }}" class="mt-7 flex flex-col gap-2 rounded-[8px] border border-line bg-surface p-2 sm:flex-row sm:items-center" role="search">
          <label class="flex min-w-0 flex-1 items-center gap-3 px-2">
            <svg class="size-5 shrink-0 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            <input name="q" aria-label="Rechercher un mémoire" placeholder="Titre, auteur, sujet…" class="h-11 w-full min-w-0 bg-transparent text-[15px] placeholder:text-muted focus:outline-none">
          </label>
          <button class="inline-flex h-11 items-center justify-center rounded-[6px] bg-navy px-5 text-sm font-semibold text-white hover:bg-navy-deep">Rechercher</button>
        </form>
        <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-muted">
          <span>Sujets consultés :</span>
          @foreach(['mobile money','digitalisation','pauvreté','IA'] as $k)
            <a href="{{ route('catalogue',['q'=>$k]) }}" class="font-medium text-navy hover:underline">{{ $k }}</a>@if(!$loop->last)<span aria-hidden="true">·</span>@endif
          @endforeach
        </div>
      </div>
      <figure class="relative overflow-hidden rounded-[12px] border border-line shadow-lift">
        <img src="{{ asset('assets/eneam-campus.png') }}" alt="Bâtiment de l’ENEAM à Abomey-Calavi" fetchpriority="high" class="aspect-video w-full object-cover">
        <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent p-4 pt-14 text-white">
          <p class="text-xs font-semibold uppercase tracking-[0.12em]">ENEAM · Abomey-Calavi</p>
          <p class="mt-1 font-serif text-lg font-semibold">Au cœur de votre campus</p>
        </figcaption>
      </figure>
    </div>
  </section>

  <section class="border-y border-line bg-surface">
    <div class="mx-auto grid max-w-[1120px] grid-cols-1 divide-y divide-line px-5 sm:grid-cols-3 sm:divide-x sm:divide-y-0 md:px-8">
      @foreach([[$stats['memoirs'],'mémoires publiés'],[$stats['filieres'],'filières'],[$stats['reads'],'lectures']] as $s)
      <div class="flex flex-col items-center gap-1 py-6 text-center"><span class="tabular font-serif text-[32px] font-semibold leading-none text-ink">{{ number_format($s[0],0,',',' ') }}</span><span class="text-[13px] text-muted">{{ $s[1] }}</span></div>
      @endforeach
    </div>
  </section>

  <section class="mx-auto max-w-[1120px] px-5 py-12 md:px-8 md:py-14">
    <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">À découvrir</p><h2 class="mt-2 font-serif text-2xl font-semibold text-ink">Derniers mémoires ajoutés</h2></div><a href="{{ route('catalogue') }}" class="text-sm font-semibold text-navy hover:underline">Voir tout le catalogue <span aria-hidden="true">→</span></a></div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($recent as $m)<x-memoir-card :memoir="$m" />@endforeach
    </div>
  </section>

  <footer class="border-t border-line bg-surface">
    <div class="mx-auto flex max-w-[1120px] flex-col gap-4 px-5 py-7 text-[13px] text-muted md:flex-row md:items-center md:justify-between md:px-8">
      <div class="flex items-center gap-2"><svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>Réservé aux étudiants et personnels de l’ENEAM</div>
      <div class="flex flex-wrap gap-x-6 gap-y-2"><span>Mentions légales</span><span>Charte de dépôt</span><span>Contact bibliothèque</span><span>© {{ now()->year }} ENEAM · Université d’Abomey-Calavi</span></div>
    </div>
  </footer>
</div>
@endsection
