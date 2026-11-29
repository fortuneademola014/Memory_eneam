@extends('layouts.shell')
@section('title','Dépôt direct – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[900px] px-4 py-6 md:px-8 md:py-8">
  <a href="{{ route('admin.index') }}" class="text-sm font-medium text-navy hover:underline">← Administration</a>
  <h1 class="mt-3 font-serif text-3xl font-semibold">Dépôt direct par l’administration</h1>
  <p class="mt-1 text-sm text-muted">Le mémoire sera publié sans circuit de validation et sans récépissé étudiant.</p>
  @if($errors->any())<div role="alert" class="mt-5 rounded-[8px] bg-st-rejected/10 p-3 text-sm text-st-rejected"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  <form method="POST" action="{{ route('admin.memoirs.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-[12px] border border-line bg-surface p-5 md:p-7">@csrf
    <div><label for="author_name" class="text-sm font-medium">Nom de l’auteur</label><input id="author_name" name="author_name" value="{{ old('author_name') }}" required maxlength="255" class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"></div>
    <div><label for="title" class="text-sm font-medium">Titre du mémoire</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="255" class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"></div>
    <div><label for="abstract" class="text-sm font-medium">Résumé</label><textarea id="abstract" name="abstract" required minlength="30" maxlength="10000" rows="5" class="mt-1.5 w-full rounded-[8px] border border-line px-3 py-2 text-sm">{{ old('abstract') }}</textarea></div>
    <div><label for="keywords" class="text-sm font-medium">Mots-clés (séparés par des virgules)</label><input id="keywords" name="keywords" value="{{ old('keywords') }}" required maxlength="500" class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div><label for="filiere_id" class="text-sm font-medium">Filière</label><select id="filiere_id" name="filiere_id" required class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"><option value="">Choisir…</option>@foreach($filieres as $filiere)<option value="{{ $filiere->id }}" @selected(old('filiere_id')==$filiere->id)>{{ $filiere->name }}</option>@endforeach</select></div>
      <div><label for="academic_year_id" class="text-sm font-medium">Année académique</label><select id="academic_year_id" name="academic_year_id" required class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"><option value="">Choisir…</option>@foreach($years as $year)<option value="{{ $year->id }}" @selected(old('academic_year_id')==$year->id)>{{ $year->label }}</option>@endforeach</select></div>
    </div>
    <div><label for="supervisor_name" class="text-sm font-medium">Encadreur</label><input id="supervisor_name" name="supervisor_name" value="{{ old('supervisor_name') }}" maxlength="255" class="mt-1.5 h-10 w-full rounded-[8px] border border-line px-3 text-sm"></div>
    <div><label for="pdf" class="text-sm font-medium">Fichier PDF (20 Mo maximum)</label><input id="pdf" name="pdf" type="file" accept=".pdf,application/pdf" required class="mt-1.5 block w-full text-sm"><p class="mt-1 text-xs text-muted">Seuls les fichiers PDF sont acceptés.</p></div>
    <button class="rounded-[8px] bg-gold px-5 py-3 text-sm font-medium text-white hover:bg-gold-deep">Enregistrer et publier</button>
  </form>
</main>
@endsection
