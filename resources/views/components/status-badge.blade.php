@props(['status'])
@php
  $map = [
    'soumis'=>['Soumis','text-st-submitted','bg-st-submitted/10'],
    'en_verification'=>['En vérification','text-st-review','bg-st-review/10'],
    'valide'=>['Validé','text-st-valid','bg-st-valid/10'],
    'publie'=>['Publié','text-st-valid','bg-st-valid/10'],
    'rejete'=>['Rejeté','text-st-rejected','bg-st-rejected/10'],
    'embargo'=>['Embargo','text-st-embargo','bg-st-embargo/10'],
    'restreint'=>['Accès restreint','text-st-embargo','bg-st-embargo/10'],
  ];
  [$label,$color,$background] = $map[$status] ?? [ucfirst($status),'text-muted','bg-line-soft'];
@endphp
<span {{ $attributes->merge(['class'=>"inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium {$color} {$background}"]) }}>
  <span class="size-1.5 rounded-full {{ $color }}"></span>{{ $label }}
</span>
