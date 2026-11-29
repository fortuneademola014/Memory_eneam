@extends('layouts.app')
@section('title','Mot de passe oublié – Memory ENEAM')
@section('body')
<main class="relative flex min-h-screen items-center justify-center bg-paper px-4 py-10">
  <div class="absolute right-4 top-4"><x-theme-toggle /></div>
  <section class="w-full max-w-[440px] rounded-[12px] border border-line bg-surface p-8 shadow-lift">
    <x-brand />
    <h1 class="mt-8 font-serif text-3xl font-semibold">Réinitialiser le mot de passe</h1>
    <p class="mt-2 text-sm text-muted">Saisissez l’adresse e-mail associée à votre compte. Nous vous enverrons un lien de réinitialisation.</p>
    @if(session('status'))<div role="status" class="mt-5 rounded-[8px] bg-st-valid/10 p-3 text-sm text-st-valid">{{ session('status') }}</div>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
      @csrf
      <div><label for="email" class="text-sm font-medium">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none"></div>
      <button class="h-11 w-full rounded-[8px] bg-navy font-medium text-white hover:bg-navy-deep">Envoyer le lien</button>
    </form>
    <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="font-medium text-navy hover:underline">Retour à la connexion</a></p>
  </section>
</main>
@endsection
