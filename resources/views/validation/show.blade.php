@extends('layouts.shell')
@section('title','Vérification '.$memoir->reference.' – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[1280px] px-4 py-6 md:px-8 md:py-8">
  <a href="{{ route('validation.index') }}" class="text-sm font-medium text-navy hover:underline">← Retour à la file</a>
  <header class="mt-4 flex flex-wrap items-start justify-between gap-4">
    <div><p class="font-mono text-sm font-semibold text-navy">{{ $memoir->reference }}</p><h1 class="mt-1 max-w-3xl font-serif text-3xl font-semibold">{{ $memoir->title }}</h1><p class="mt-2 text-sm text-muted">{{ $memoir->depositor?->name }} · {{ $memoir->depositor?->matricule }} · {{ $memoir->filiere->name }} · {{ $memoir->academicYear->label }}</p></div>
    <x-status-badge :status="$memoir->status" />
  </header>

  <dl class="mt-6 grid gap-4 rounded-[12px] border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
    <div><dt class="text-xs text-muted">Encadreur</dt><dd class="mt-1 text-sm font-medium">{{ $memoir->supervisor_name ?: '—' }}</dd></div>
    <div><dt class="text-xs text-muted">Déposé le</dt><dd class="mt-1 text-sm font-medium">{{ $memoir->submitted_at?->translatedFormat('d F Y à H:i') }}</dd></div>
    <div class="sm:col-span-2"><dt class="text-xs text-muted">Mots-clés</dt><dd class="mt-1 flex flex-wrap gap-1.5">@foreach($memoir->keywords as $keyword)<span class="rounded-full bg-paper px-2 py-1 text-xs">{{ $keyword->keyword }}</span>@endforeach</dd></div>
    <div class="sm:col-span-2 lg:col-span-4"><dt class="text-xs text-muted">Résumé</dt><dd class="mt-1 text-sm leading-relaxed">{{ $memoir->abstract }}</dd></div>
  </dl>

  <section class="mt-6 overflow-hidden rounded-[12px] border border-line bg-surface">
    <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3"><h2 class="font-medium">PDF déposé</h2><a href="{{ route('validation.file',$memoir) }}" target="_blank" rel="noopener" class="text-sm font-medium text-navy hover:underline">Ouvrir dans un nouvel onglet</a></div>
    <iframe title="Aperçu du mémoire PDF" src="{{ route('validation.file',$memoir) }}" class="h-[70vh] min-h-[480px] w-full"></iframe>
  </section>

  <section class="mt-6 rounded-[12px] border border-line bg-surface p-5">
    <h2 class="font-serif text-xl font-semibold">Décision de la bibliothèque</h2>
    @if($memoir->status==='soumis')
      <p class="mt-1 text-sm text-muted">Après comparaison avec l’exemplaire papier, démarrez la vérification pour enregistrer le changement de statut.</p>
      <form method="POST" action="{{ route('validation.start',$memoir) }}" class="mt-4">@csrf<button class="rounded-[8px] bg-gold px-5 py-2.5 text-sm font-medium text-white hover:bg-gold-deep">En cours de vérification</button></form>
    @else
      <p class="mt-1 text-sm text-muted">Choisissez une décision après comparaison avec l’exemplaire papier.</p>
      <div class="mt-5 grid gap-4 lg:grid-cols-2">
        <form method="POST" action="{{ route('validation.decide',$memoir) }}" class="rounded-[10px] border border-st-valid/20 bg-st-valid/[0.04] p-4">
          @csrf
          <input type="hidden" name="decision" value="valider">
          <h3 class="font-semibold text-st-valid">Conforme : publier le mémoire</h3>
          <label class="mt-4 flex items-start gap-2 text-sm"><input type="checkbox" name="download_disabled" value="1" class="mt-1 size-4 rounded accent-navy"><span>Désactiver le téléchargement (lecture en ligne uniquement)</span></label>
          <button class="mt-4 rounded-[8px] bg-st-valid px-4 py-2.5 text-sm font-medium text-white">Valider et publier</button>
        </form>
        <form method="POST" action="{{ route('validation.decide',$memoir) }}" class="rounded-[10px] border border-st-rejected/20 bg-st-rejected/[0.04] p-4">
          @csrf
          <input type="hidden" name="decision" value="rejeter">
          <h3 class="font-semibold text-st-rejected">Non conforme : rejeter</h3>
          <label for="rejection_reason" class="mt-4 block text-sm font-medium">Motif obligatoire</label>
          <textarea id="rejection_reason" name="rejection_reason" required maxlength="1000" rows="3" class="mt-1.5 w-full rounded-[8px] border border-line px-3 py-2 text-sm"></textarea>
          <button class="mt-3 rounded-[8px] bg-st-rejected px-4 py-2.5 text-sm font-medium text-white">Rejeter le dépôt</button>
        </form>
      </div>
    @endif
    @if($errors->any())<div role="alert" class="mt-4 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected">{{ $errors->first() }}</div>@endif
  </section>
</main>
@endsection
