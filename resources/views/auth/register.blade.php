@extends('layouts.app')
@section('title','Inscription – Memory ENEAM')
@section('body')
<main class="relative flex min-h-screen items-center justify-center bg-paper px-4 py-10">
  <div class="absolute right-4 top-4"><x-theme-toggle /></div>
  <section class="w-full max-w-[480px] rounded-[12px] border border-line bg-surface p-6 shadow-lift sm:p-8">
    <x-brand />
    <h1 class="mt-8 font-serif text-3xl font-semibold">Créer votre compte étudiant</h1>
    <p class="mt-2 text-sm text-muted">L’inscription est réservée aux étudiants dont le matricule figure dans la base de l’ENEAM.</p>
    @if($errors->any())
      <div role="alert" class="mt-5 rounded-[8px] border border-st-rejected/20 bg-st-rejected/[0.06] p-3 text-sm text-st-rejected">
        <ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif
    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5">
      @csrf
      <div>
        <label for="matricule" class="text-sm font-medium">Matricule ENEAM</label>
        <input id="matricule" name="matricule" value="{{ old('matricule') }}" required autocomplete="off" placeholder="10545625" pattern="(?:[0-9]{8}|ENEAM-[0-9]{4}-[0-9]{4})" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm uppercase focus:border-gold focus:outline-none">
        <p class="mt-1 text-xs text-muted">Format : 8 chiffres ou ENEAM-AAAA-NNNN</p>
      </div>
      <div>
        <label for="email" class="text-sm font-medium">Adresse e-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none">
      </div>
      <div>
        <label for="password" class="text-sm font-medium">Mot de passe</label>
        <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none">
        <p class="mt-1 text-xs text-muted">Au moins 8 caractères.</p>
      </div>
      <div>
        <label for="password_confirmation" class="text-sm font-medium">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1.5 h-11 w-full rounded-[8px] border border-line px-3 text-sm focus:border-gold focus:outline-none">
      </div>
      <button class="h-12 w-full rounded-[8px] bg-navy font-medium text-white hover:bg-navy-deep">Créer mon compte</button>
    </form>
    <p class="mt-6 text-center text-sm text-muted">Déjà inscrit ? <a href="{{ route('login') }}" class="font-medium text-navy hover:underline">Se connecter</a></p>
  </section>
</main>
@endsection
