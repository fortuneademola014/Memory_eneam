@extends('layouts.shell')
@section('title','Mon profil – Memory ENEAM')
@section('content')
<div class="mx-auto max-w-[760px] px-4 py-8 md:px-8">
  <h1 class="font-serif text-3xl font-semibold">Mon profil</h1>
  <p class="mt-2 text-sm text-muted">{{ auth()->user()->name }} · {{ auth()->user()->email }} · {{ auth()->user()->role }}</p>
  <section class="mt-8 rounded-[12px] border border-line bg-surface p-6">
    <h2 class="font-serif text-xl font-semibold">Modifier le mot de passe</h2>
    @if($errors->any())<div role="alert" class="mt-4 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
      @csrf @method('PUT')
      <div><label for="current_password" class="text-sm font-medium">Mot de passe actuel</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm"></div>
      <div><label for="password" class="text-sm font-medium">Nouveau mot de passe</label><input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm"></div>
      <div><label for="password_confirmation" class="text-sm font-medium">Confirmer le nouveau mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm"></div>
      <button class="rounded-[8px] bg-navy px-5 py-2.5 text-sm font-medium text-white hover:bg-navy-deep">Enregistrer</button>
    </form>
  </section>
</div>
@endsection
