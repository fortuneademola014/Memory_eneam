@extends('layouts.shell')
@section('title','Mes dépôts – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[1200px] px-4 py-6 md:px-8 md:py-8">
  <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div><h1 class="font-serif text-[32px] font-semibold">Mes dépôts</h1><p class="mt-1 text-sm text-muted">Suivez l’avancement de vos mémoires déposés.</p></div>
    <a href="{{ route('deposits.create') }}" class="inline-flex h-10 items-center justify-center rounded-[8px] bg-gold px-4 text-sm font-medium text-white hover:bg-gold-deep">+ Nouveau dépôt</a>
  </header>
  <p class="mt-6 text-sm text-muted">{{ $memoirs->total() }} dépôt(s)</p>
  <div class="mt-4 space-y-4">
    @forelse($memoirs as $memoir)
      <article class="rounded-[12px] border border-line bg-surface p-5 shadow-rest">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
          <div class="min-w-0">
            <h2 class="font-serif text-lg font-semibold">{{ $memoir->title }}</h2>
            <p class="mt-1 text-sm text-muted">{{ $memoir->filiere->name }} · {{ $memoir->academicYear->label }} · {{ $memoir->submitted_at?->translatedFormat('d F Y') }}</p>
            <p class="mt-2 font-mono text-sm font-semibold text-navy">{{ $memoir->reference }}</p>
          </div>
          <div class="flex items-center gap-2"><x-status-badge :status="$memoir->status" />@if($memoir->status==='valide')<a href="{{ route('memoires.show',$memoir) }}" class="rounded-[8px] border border-line px-3 py-2 text-sm font-medium">Voir au catalogue</a>@endif</div>
        </div>

        @if($memoir->status==='rejete')
          <div class="mt-5 rounded-[8px] bg-st-rejected/[0.06] p-4 text-sm text-st-rejected">
            <p class="font-semibold">Motif du rejet</p><p class="mt-1">{{ $memoir->rejection_reason }}</p>
            <p class="mt-2 text-xs">Après correction, soumettez une nouvelle version comme un nouveau dépôt.</p>
          </div>
        @else
          @php($currentStep = ['soumis'=>0,'en_verification'=>1,'valide'=>2][$memoir->status] ?? 0)
          <ol class="mt-6 grid grid-cols-3 gap-2">
            @foreach(['Soumis','En vérification','Validé et publié'] as $index=>$label)
              <li class="border-t-2 pt-2 text-xs {{ $index<=$currentStep?'border-navy font-medium text-ink':'border-line text-muted' }}">{{ $label }}</li>
            @endforeach
          </ol>
        @endif
        <div class="mt-5 flex flex-wrap gap-3 border-t border-line pt-4">
          <a href="{{ route('deposits.receipt',$memoir) }}" class="text-sm font-medium text-navy hover:underline">Télécharger le récépissé</a>
          @if($memoir->status==='valide')<span class="text-sm text-muted">Le mémoire est disponible dans le catalogue.</span>@endif
        </div>
      </article>
    @empty
      <div class="rounded-[12px] border border-dashed border-line bg-surface"><x-empty-state title="Vous n’avez pas encore déposé de mémoire" text="Vous pouvez déposer un mémoire corrigé pour le faire vérifier par la bibliothèque." action="+ Nouveau dépôt" :href="route('deposits.create')" /></div>
    @endforelse
  </div>
  <div class="mt-6">{{ $memoirs->links() }}</div>
</main>
@endsection
