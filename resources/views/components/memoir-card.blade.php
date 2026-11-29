@props(['memoir','favorite'=>false])
<article class="group relative flex h-full flex-col rounded-[8px] border border-line bg-surface transition-colors hover:border-navy/40">
  <div class="flex flex-1 flex-col p-5">
    <div class="flex items-center justify-between gap-3">
      <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-muted">Mémoire · {{ $memoir->academicYear->label }}</span>
      <span class="rounded border border-line px-2 py-0.5 text-[10px] font-semibold tracking-wide text-muted">PDF</span>
    </div>
    <h3 class="mt-4 font-serif text-[18px] font-semibold leading-snug text-ink">
      <a href="{{ route('memoires.show',$memoir) }}" class="line-clamp-2 text-left after:absolute after:inset-0 group-hover:text-navy">
        {{ $memoir->title }}
      </a>
    </h3>
    <div class="mt-4 flex items-center gap-2 text-[13px]">
      <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-navy-soft text-[10px] font-semibold text-navy">{{ $memoir->authorInitials() }}</span>
      <span class="truncate font-medium text-ink/85">{{ $memoir->authorDisplayName() }}</span>
    </div>
    <p class="mt-3 text-[13px] text-muted">{{ $memoir->filiere->name }}</p>
    @if($memoir->keywords->isNotEmpty())
      <p class="mt-3 text-xs leading-relaxed text-muted"><span class="font-medium text-ink/75">Thèmes :</span> {{ $memoir->keywords->take(3)->pluck('keyword')->implode(', ') }}</p>
    @endif
    <div class="mt-auto flex items-center justify-between border-t border-line-soft pt-4">
      <span class="tabular flex items-center gap-1.5 text-[13px] text-muted">
        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        {{ number_format($memoir->reads_count,0,',',' ') }} lectures
      </span>
      @if(auth()->check() && auth()->user()->role === 'etudiant')
      <form method="POST" action="{{ route('memoires.favorite',$memoir) }}" class="relative z-10">@csrf
        <button aria-label="Favori" class="rounded-full p-1.5 {{ $favorite ? 'text-st-rejected':'text-muted hover:bg-navy-soft hover:text-navy' }}">
          <svg class="size-[18px]" fill="{{ $favorite ? 'currentColor':'none' }}" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
        </button>
      </form>
      @endif
    </div>
  </div>
</article>
