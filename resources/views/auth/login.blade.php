@extends('layouts.app')
@section('title','Connexion – Memory ENEAM')
@section('body')
<div class="relative flex min-h-screen items-center justify-center bg-paper px-4 py-10">
  <div class="absolute right-4 top-4"><x-theme-toggle /></div>
  <div class="w-full max-w-[440px] rounded-[12px] border border-line bg-surface p-8 shadow-lift">
    <x-brand />
    <h1 class="mt-10 font-serif text-3xl font-semibold">Bon retour parmi nous</h1>
    <p class="mt-2 text-sm text-muted">Connectez-vous avec votre matricule ou votre adresse e-mail.</p>
    @if(session('status'))<div role="status" class="mt-5 rounded-[8px] bg-st-valid/10 p-3 text-sm text-st-valid">{{ session('status') }}</div>@endif
    @if($errors->any())<div role="alert" class="mt-6 rounded-[8px] border border-st-rejected/20 bg-st-rejected/[0.06] p-3 text-[13px] text-st-rejected">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-5 {{ $errors->any()?'animate-shake':'' }}">@csrf
      <div class="flex flex-col gap-1.5"><label class="text-sm font-medium">Matricule ou e-mail</label><input name="login" value="{{ old('login') }}" class="h-10 w-full rounded-[8px] border {{ $errors->has('login')?'border-st-rejected':'border-line' }} px-3 text-sm focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40"></div>
      <div class="flex flex-col gap-1.5"><label class="text-sm font-medium">Mot de passe</label><input name="password" type="password" class="h-10 w-full rounded-[8px] border {{ $errors->any()?'border-st-rejected':'border-line' }} px-3 text-sm focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40"></div>
      <div class="flex items-center justify-between text-[13px]"><label class="flex items-center gap-2"><input type="checkbox" name="remember" class="size-4 rounded accent-navy">Rester connecté</label><a href="{{ route('password.request') }}" class="font-medium text-navy hover:underline">Mot de passe oublié ?</a></div>
      <button class="h-12 rounded-[8px] bg-navy text-[15px] font-medium text-white hover:bg-navy-deep">Se connecter</button>
    </form>
    <p class="mt-6 text-center text-sm text-muted">Pas encore de compte ? <a href="{{ route('register') }}" class="font-medium text-navy hover:underline">Créer un compte</a></p>
  </div>
</div>
@endsection
