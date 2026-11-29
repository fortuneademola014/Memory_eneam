<a href="{{ route('landing') }}" aria-label="Memory ENEAM — accueil" {{ $attributes->merge(['class' => 'flex shrink-0 items-center gap-2.5']) }}>
  <img src="{{ asset('assets/eneam-logo.png') }}" alt="" class="size-11 rounded-[6px] bg-white object-contain p-0.5 sm:size-12">
  <span class="flex flex-col leading-none">
    <span class="font-serif text-lg font-semibold text-ink">Memory</span>
    <span class="mt-1 text-[10px] font-semibold tracking-[0.14em] text-gold">ENEAM</span>
  </span>
</a>
