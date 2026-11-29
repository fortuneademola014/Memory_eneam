@extends('layouts.shell')
@section('title','Administration – Memory ENEAM')
@section('content')
<main class="mx-auto max-w-[1360px] px-4 py-6 md:px-8 md:py-8">
  <header class="flex flex-wrap items-end justify-between gap-4">
    <div><h1 class="font-serif text-3xl font-semibold">Administration</h1><p class="mt-1 text-sm text-muted">Gérez les comptes, les référentiels et la base des matricules.</p></div>
    <a href="{{ route('admin.memoirs.create') }}" class="rounded-[8px] bg-gold px-4 py-2.5 text-sm font-medium text-white hover:bg-gold-deep">+ Dépôt direct</a>
  </header>
  <section class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
    @foreach($stats as $label=>$value)<div class="rounded-[10px] border border-line bg-surface p-4"><p class="text-xs text-muted">{{ $label }}</p><p class="mt-1 font-serif text-2xl font-semibold">{{ $value }}</p></div>@endforeach
  </section>
  @if($errors->any())<div role="alert" class="mt-5 rounded-[8px] border border-st-rejected/20 bg-st-rejected/[0.06] p-3 text-sm text-st-rejected"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

  @php($tabs=['utilisateurs'=>'Utilisateurs','filieres'=>'Filières','annees'=>'Années académiques','matricules'=>'Matricules','statistiques'=>'Statistiques'])
  <nav class="mt-7 flex gap-1 overflow-x-auto border-b border-line">
    @foreach($tabs as $key=>$label)<a href="{{ route('admin.index',['tab'=>$key]) }}" class="-mb-px whitespace-nowrap border-b-2 px-3 py-3 text-sm {{ $tab===$key?'border-gold font-semibold text-ink':'border-transparent text-muted hover:text-ink' }}">{{ $label }}</a>@endforeach
  </nav>

  @if($tab==='utilisateurs')
    <section class="mt-6 rounded-[12px] border border-line bg-surface p-5">
      <h2 class="font-serif text-xl font-semibold">Créer un compte validateur</h2>
      <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">@csrf
        <input name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Nom complet" class="h-10 rounded-[8px] border border-line px-3 text-sm">
        <input name="email" type="email" value="{{ old('email') }}" required placeholder="bibliothecaire@eneam.bj" class="h-10 rounded-[8px] border border-line px-3 text-sm">
        <input name="password" type="password" required minlength="8" placeholder="Mot de passe provisoire" class="h-10 rounded-[8px] border border-line px-3 text-sm">
        <input name="password_confirmation" type="password" required minlength="8" placeholder="Confirmer le mot de passe" class="h-10 rounded-[8px] border border-line px-3 text-sm">
        <button class="rounded-[8px] bg-navy px-4 py-2.5 text-sm font-medium text-white sm:col-span-2 lg:col-span-4">Créer le compte bibliothécaire</button>
      </form>
    </section>

    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <div class="border-b border-line p-4"><form method="GET" action="{{ route('admin.index') }}" class="flex gap-2"><input type="hidden" name="tab" value="utilisateurs"><input name="q" value="{{ request('q') }}" placeholder="Nom, e-mail ou matricule" class="h-10 w-full max-w-sm rounded-[8px] border border-line px-3 text-sm"><button class="rounded-[8px] border border-line px-4 text-sm">Rechercher</button></form></div>
    </section>

    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-semibold">Étudiants</h2>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Étudiant</th><th class="px-4 py-3">Matricule</th><th class="px-4 py-3">Filière</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3 text-right">Actions</th></tr>
          </thead>
          <tbody class="divide-y divide-line">
            @foreach($users as $user)
              <tr>
                <td class="px-4 py-3"><p class="font-medium">{{ $user->name }}</p><p class="text-xs text-muted">{{ $user->email }}</p></td>
                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $user->matricule ?: '—' }}</td>
                <td class="px-4 py-3">{{ $user->filiere?->name ?? 'Non renseignée' }}</td>
                <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $user->is_active?'bg-st-valid/10 text-st-valid':'bg-st-rejected/10 text-st-rejected' }}">{{ $user->is_active?'Actif':'Désactivé' }}</span></td>
                <td class="px-4 py-3">
                  <form method="POST" action="{{ route('admin.users.active',$user) }}" class="flex justify-end gap-2">@csrf @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $user->is_active?'0':'1' }}">
                    <button @disabled($user->is(auth()->user())) class="rounded-[8px] border border-line px-3 py-2 text-xs font-medium hover:bg-paper disabled:cursor-not-allowed disabled:opacity-40">{{ $user->is_active?'Désactiver':'Activer' }}</button>
                  </form>
                </td>
              </tr>
            @endforeach
            @if($users->isEmpty())<tr><td colspan="5" class="px-4 py-6 text-center text-muted">Aucun étudiant trouvé dans la base.</td></tr>@endif
          </tbody>
        </table>
      </div>
      <div class="p-4">{{ $users->links() }}</div>
    </section>

    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-semibold">Validateurs</h2>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Validateur</th><th class="px-4 py-3">Rôle</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3 text-right">Actions</th></tr>
          </thead>
          <tbody class="divide-y divide-line">
            @foreach($validators as $validator)
              <tr>
                <td class="px-4 py-3"><p class="font-medium">{{ $validator->name }}</p><p class="text-xs text-muted">{{ $validator->email }}</p></td>
                <td class="px-4 py-3">
                  <form method="POST" action="{{ route('admin.users.role',$validator) }}" class="flex gap-2">@csrf @method('PUT')
                    <label class="sr-only" for="role-{{ $validator->id }}">Rôle</label>
                    <select id="role-{{ $validator->id }}" name="role" class="h-9 rounded border border-line px-2"><option value="bibliothecaire" @selected($validator->role==='bibliothecaire')>Bibliothécaire</option><option value="admin" @selected($validator->role==='admin')>Admin</option></select>
                    <button class="text-xs font-medium text-navy">Modifier</button>
                  </form>
                </td>
                <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $validator->is_active?'bg-st-valid/10 text-st-valid':'bg-st-rejected/10 text-st-rejected' }}">{{ $validator->is_active?'Actif':'Désactivé' }}</span></td>
                <td class="px-4 py-3">
                  <form method="POST" action="{{ route('admin.users.active',$validator) }}" class="flex justify-end">@csrf @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $validator->is_active?'0':'1' }}">
                    <button class="rounded-[8px] border border-line px-3 py-2 text-xs font-medium hover:bg-paper">{{ $validator->is_active?'Désactiver':'Activer' }}</button>
                  </form>
                </td>
              </tr>
            @endforeach
            @if($validators->isEmpty())<tr><td colspan="4" class="px-4 py-6 text-center text-muted">Aucun validateur trouvé dans la base.</td></tr>@endif
          </tbody>
        </table>
      </div>
      <div class="p-4">{{ $validators->links() }}</div>
    </section>

    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <h2 class="border-b border-line px-4 py-3 font-serif text-lg font-semibold">Administrateurs</h2>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[600px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted"><tr><th class="px-4 py-3">Administrateur</th><th class="px-4 py-3">Rôle</th><th class="px-4 py-3 text-right">Statut</th></tr></thead>
          <tbody class="divide-y divide-line">
            @foreach($administrators as $administrator)
              <tr><td class="px-4 py-3"><p class="font-medium">{{ $administrator->name }}</p><p class="text-xs text-muted">{{ $administrator->email }}</p></td><td class="px-4 py-3 font-medium text-gold-deep">Administrateur</td><td class="px-4 py-3 text-right"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $administrator->is_active?'bg-st-valid/10 text-st-valid':'bg-st-rejected/10 text-st-rejected' }}">{{ $administrator->is_active?'Actif':'Désactivé' }}</span></td></tr>
            @endforeach
            @if($administrators->isEmpty())<tr><td colspan="3" class="px-4 py-6 text-center text-muted">Aucun administrateur trouvé dans la base.</td></tr>@endif
          </tbody>
        </table>
      </div>
      <div class="p-4">{{ $administrators->links() }}</div>
    </section>
  @elseif($tab==='filieres')
    <section class="mt-6 rounded-[12px] border border-line bg-surface p-5">
      <h2 class="font-serif text-xl font-semibold">Ajouter une filière</h2>
      <form method="POST" action="{{ route('admin.filieres.store') }}" class="mt-3 flex max-w-xl gap-2">@csrf<input name="name" required maxlength="255" placeholder="Nom de la filière" class="h-10 flex-1 rounded-[8px] border border-line px-3 text-sm"><button class="rounded-[8px] bg-navy px-4 text-sm font-medium text-white">Ajouter</button></form>
    </section>
    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted"><tr><th class="px-4 py-3">Filière</th><th class="px-4 py-3">Mémoires</th><th class="px-4 py-3 text-right">Actions</th></tr></thead>
          <tbody class="divide-y divide-line">
            @foreach($filieres as $filiere)
              <tr>
                <td class="px-4 py-3"><form id="filiere-{{ $filiere->id }}" method="POST" action="{{ route('admin.filieres.update',$filiere) }}">@csrf @method('PUT')<input name="name" value="{{ $filiere->name }}" required class="h-9 w-full min-w-[220px] rounded-[8px] border border-line px-3"></form></td>
                <td class="px-4 py-3">{{ $filiere->memoirs_count }}</td>
                <td class="px-4 py-3"><div class="flex justify-end gap-2"><button form="filiere-{{ $filiere->id }}" class="rounded-[8px] border border-line px-3 py-2 text-xs font-medium hover:bg-paper">Modifier</button>@if($filiere->memoirs_count===0)<form method="POST" action="{{ route('admin.filieres.destroy',$filiere) }}" onsubmit="return confirm('Supprimer cette filière ?')">@csrf @method('DELETE')<button class="rounded-[8px] border border-st-rejected/30 px-3 py-2 text-xs font-medium text-st-rejected hover:bg-st-rejected/5">Supprimer</button></form>@endif</div></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @elseif($tab==='annees')
    <section class="mt-6 rounded-[12px] border border-line bg-surface p-5">
      <h2 class="font-serif text-xl font-semibold">Ajouter une année académique</h2>
      <form method="POST" action="{{ route('admin.years.store') }}" class="mt-3 flex flex-wrap items-center gap-3">@csrf<input name="label" required maxlength="20" placeholder="2025–2026" class="h-10 rounded-[8px] border border-line px-3 text-sm"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_current" value="1" class="size-4 rounded accent-navy">Année en cours</label><button class="rounded-[8px] bg-navy px-4 py-2.5 text-sm font-medium text-white">Ajouter</button></form>
    </section>
    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted"><tr><th class="px-4 py-3">Année</th><th class="px-4 py-3">Mémoires</th><th class="px-4 py-3">Année en cours</th><th class="px-4 py-3 text-right">Actions</th></tr></thead>
          <tbody class="divide-y divide-line">
            @foreach($years as $year)
              <tr>
                <td class="px-4 py-3"><form id="year-{{ $year->id }}" method="POST" action="{{ route('admin.years.update',$year) }}">@csrf @method('PUT')<input name="label" value="{{ $year->label }}" required maxlength="20" class="h-9 w-full min-w-[150px] rounded-[8px] border border-line px-3"></form></td>
                <td class="px-4 py-3">{{ $year->memoirs_count }}</td>
                <td class="px-4 py-3"><label class="inline-flex items-center gap-2"><input form="year-{{ $year->id }}" type="checkbox" name="is_current" value="1" @checked($year->is_current) class="size-4 rounded accent-navy"><span>{{ $year->is_current?'Oui':'Non' }}</span></label></td>
                <td class="px-4 py-3"><div class="flex justify-end gap-2"><button form="year-{{ $year->id }}" class="rounded-[8px] border border-line px-3 py-2 text-xs font-medium hover:bg-paper">Modifier</button>@if($year->memoirs_count===0 && !$year->is_current)<form method="POST" action="{{ route('admin.years.destroy',$year) }}" onsubmit="return confirm('Supprimer cette année ?')">@csrf @method('DELETE')<button class="rounded-[8px] border border-st-rejected/30 px-3 py-2 text-xs font-medium text-st-rejected hover:bg-st-rejected/5">Supprimer</button></form>@endif</div></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @elseif($tab==='matricules')
    <section class="mt-6 rounded-[12px] border border-line bg-surface p-5">
      <h2 class="font-serif text-xl font-semibold">Importer la base officielle des étudiants</h2>
      <p class="mt-1 text-sm text-muted">CSV UTF-8 requis avec les en-têtes <code>matricule,nom,prenoms</code> et éventuellement <code>filiere</code>. Les matricules existants seront actualisés.</p>
      <form method="POST" action="{{ route('admin.registry.import') }}" enctype="multipart/form-data" class="mt-5 flex flex-wrap items-center gap-3">@csrf<input type="file" name="registry" accept=".csv,text/csv" required class="max-w-full text-sm"><button class="rounded-[8px] bg-navy px-4 py-2.5 text-sm font-medium text-white">Importer le CSV</button></form>
      <p class="mt-4 text-sm font-medium">{{ $stats['Matricules importés'] }} matricule(s) dans le registre.</p>
    </section>
    <section class="mt-5 overflow-hidden rounded-[12px] border border-line bg-surface">
      <h2 class="border-b border-line p-4 font-medium">Derniers matricules importés ou actualisés</h2>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-muted"><tr><th class="px-4 py-3">Matricule</th><th class="px-4 py-3">Étudiant</th><th class="px-4 py-3">Filière</th></tr></thead>
          <tbody class="divide-y divide-line">
            @forelse($recentStudents as $student)<tr><td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $student->matricule }}</td><td class="px-4 py-3">{{ $student->prenoms }} {{ $student->nom }}</td><td class="px-4 py-3 text-muted">{{ $student->filiere ?: 'Filière non renseignée' }}</td></tr>@empty<tr><td colspan="3" class="px-4 py-6 text-center text-muted">Aucun matricule importé.</td></tr>@endforelse
          </tbody>
        </table>
      </div>
    </section>
  @else
    <section class="mt-6 grid gap-5 lg:grid-cols-2">
      <div class="rounded-[12px] border border-line bg-surface p-5"><h2 class="font-serif text-xl font-semibold">Mémoires publiés par filière</h2><div class="mt-4 space-y-3">@foreach($byFiliere as $filiere)<div><div class="flex justify-between text-sm"><span>{{ $filiere->name }}</span><span>{{ $filiere->memoirs_count }}</span></div><div class="mt-1 h-2 rounded bg-line"><div class="h-2 rounded bg-navy" style="width:{{ $byFiliere->max('memoirs_count') ? 100*$filiere->memoirs_count/$byFiliere->max('memoirs_count') : 0 }}%"></div></div></div>@endforeach</div></div>
      <div class="rounded-[12px] border border-line bg-surface p-5"><h2 class="font-serif text-xl font-semibold">Mémoires les plus consultés</h2><ol class="mt-4 space-y-3">@foreach($topMemoirs as $memoir)<li class="flex justify-between gap-4 text-sm"><span class="line-clamp-2">{{ $memoir->title }}</span><span class="shrink-0 text-muted">{{ number_format($memoir->reads_count,0,',',' ') }}</span></li>@endforeach</ol></div>
    </section>
  @endif
</main>
@endsection
