@extends('layouts.shell')
@section('title','Notifications – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[920px] px-4 py-6 md:px-8 md:py-8">
  <header class="flex items-end justify-between gap-4">
    <div><h1 class="font-serif text-3xl font-semibold">Notifications</h1><p class="mt-1 text-sm text-muted">Suivez les changements de statut de vos dépôts.</p></div>
    <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="text-sm font-medium text-navy hover:underline">Tout marquer comme lu</button></form>
  </header>
  @php($tabs=['toutes'=>'Toutes','non-lues'=>'Non lues','validations'=>'Validations','rejets'=>'Rejets'])
  <nav class="mt-6 flex gap-1 border-b border-line">@foreach($tabs as $key=>$label)<a href="{{ route('notifications.index',['tab'=>$key]) }}" class="-mb-px border-b-2 px-3 py-3 text-sm {{ $tab===$key?'border-gold font-semibold':'border-transparent text-muted' }}">{{ $label }}</a>@endforeach</nav>
  <div class="mt-4 divide-y divide-line overflow-hidden rounded-[12px] border border-line bg-surface">
    @forelse($notifications as $notification)
      <article class="flex gap-4 p-4 {{ $notification->read_at?'':'bg-navy/[0.025]' }}">
        <span class="mt-1 size-2 shrink-0 rounded-full {{ $notification->read_at?'bg-line':'bg-gold' }}"></span>
        <div class="min-w-0 flex-1"><h2 class="font-medium">{{ $notification->title }}</h2><p class="mt-1 text-sm text-muted">{{ $notification->message }}</p><p class="mt-2 text-xs text-muted">{{ $notification->created_at->translatedFormat('d F Y à H:i') }}</p>
          @if($notification->action_url)<a href="{{ $notification->action_url }}" class="mt-2 inline-block text-sm font-medium text-navy hover:underline">{{ $notification->action_label ?: 'Ouvrir' }}</a>@endif
        </div>
        @if(!$notification->read_at)<form method="POST" action="{{ route('notifications.read',$notification) }}">@csrf<button class="shrink-0 text-xs font-medium text-navy hover:underline">Marquer comme lue</button></form>@endif
      </article>
    @empty
      <p class="p-8 text-center text-sm text-muted">Aucune notification.</p>
    @endforelse
  </div>
  <div class="mt-5">{{ $notifications->links() }}</div>
</main>
@endsection
