@extends('layouts.shell')
@section('title','Dépôt confirmé – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[760px] px-4 py-10 md:px-8">
  <section class="rounded-[12px] border border-line bg-surface p-6 text-center shadow-rest md:p-10">
    <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-st-valid/10 text-st-valid"><svg class="size-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg></span>
    <h1 class="mt-5 font-serif text-3xl font-semibold">Votre dépôt est enregistré</h1>
    <p class="mt-2 text-sm text-muted">Conservez et imprimez le récépissé. Présentez-le avec l’exemplaire papier à la bibliothèque.</p>
    <div class="mx-auto mt-6 max-w-md rounded-[10px] bg-paper p-5 text-left">
      <p class="text-xs font-semibold uppercase tracking-wide text-muted">Numéro de référence</p>
      <p class="mt-1 font-mono text-2xl font-bold text-navy">{{ $memoir->reference }}</p>
      <p class="mt-3 font-medium">{{ $memoir->title }}</p>
      <p class="mt-1 text-sm text-muted">{{ $memoir->filiere->name }} · {{ $memoir->academicYear->label }}</p>
      <div class="mt-3"><x-status-badge status="soumis" /></div>
    </div>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
      <a href="{{ route('deposits.receipt', $memoir) }}" class="rounded-[8px] bg-navy px-5 py-3 text-sm font-medium text-white hover:bg-navy-deep">Télécharger le récépissé PDF</a>
      <a href="{{ route('deposits.index') }}" class="rounded-[8px] border border-line px-5 py-3 text-sm font-medium hover:bg-paper">Mes dépôts</a>
    </div>
  </section>
</main>
@endsection
