<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <style>
    @page { margin: 55px; }
    body { font-family: DejaVu Sans, sans-serif; color: #17243a; line-height: 1.65; }
    .center { text-align: center; }
    .muted { color: #637087; font-size: 12px; }
    h1 { margin-top: 85px; font-size: 25px; text-align: center; }
    .abstract { margin-top: 70px; }
    .demo { margin-top: 60px; padding: 12px; background: #f5f2eb; color: #746b59; font-size: 11px; text-align: center; }
  </style>
</head>
<body>
  <p class="center"><strong>RÉPUBLIQUE DU BÉNIN</strong><br>Université d’Abomey-Calavi<br>École Nationale d’Économie Appliquée et de Management</p>
  <p class="center muted">Mémoire de fin de formation · {{ $memoir->academicYear->label }}</p>
  <h1>{{ $memoir->title }}</h1>
  <p class="center">Présenté par {{ $memoir->authorDisplayName() }}<br>Filière : {{ $memoir->filiere->name }}<br>Encadreur : {{ $memoir->supervisor_name ?: 'Non renseigné' }}</p>
  <section class="abstract">
    <h2>Résumé</h2>
    <p>{{ $memoir->abstract }}</p>
    <p><strong>Mots-clés :</strong> {{ $memoir->keywords->pluck('keyword')->join(', ') }}</p>
  </section>
  <p class="demo">Document fictif généré à titre de démonstration. Il ne constitue pas un mémoire officiel.</p>
</body>
</html>
