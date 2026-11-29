@extends('layouts.app')
@section('title','Nouveau mot de passe – Memory ENEAM')
@section('body')
<main class="relative flex min-h-screen items-center justify-center bg-paper px-4 py-10">
  <div class="absolute right-4 top-4"><x-theme-toggle /></div>
  <section class="w-full max-w-[440px] rounded-[12px] border border-line bg-surface p-8 shadow-lift">
    <x-brand />
    <h1 class="mt-8 font-serif text-3xl font-semibold">Choisir un nouveau mot de passe</h1>
    @if($errors->any())<div role="alert" class="mt-5 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div><label for="email" class="text-sm font-medium">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none"></div>
      <div><label for="password" class="text-sm font-medium">Nouveau mot de passe</label><input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none"><p class="mt-1 text-xs text-muted">Au moins 8 caractères.</p></div>
      <div><label for="password_confirmation" class="text-sm font-medium">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none"></div>
      <button class="h-11 w-full rounded-[8px] bg-navy font-medium text-white hover:bg-navy-deep">Enregistrer le mot de passe</button>
    </form>
  </section>
</main>
@endsection
