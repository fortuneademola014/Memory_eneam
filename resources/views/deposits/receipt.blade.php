<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <style>
    @page { margin: 42px; }
    body { font-family: DejaVu Sans, sans-serif; color: #17243a; font-size: 12px; }
    .brand { color: #1f4e79; font-size: 20px; font-weight: bold; }
    .muted { color: #687386; }
    .card { border: 1px solid #dfe4ea; border-radius: 8px; padding: 18px; margin-top: 24px; }
    .reference { color: #1f4e79; font-size: 24px; font-weight: bold; }
    .label { color: #687386; font-size: 10px; text-transform: uppercase; margin-top: 18px; }
    .value { font-size: 13px; margin-top: 4px; }
    .status { display: inline-block; color: #1d4ed8; background: #eaf1ff; padding: 6px 12px; border-radius: 20px; margin-top: 18px; }
    .note { border-top: 1px solid #dfe4ea; margin-top: 34px; padding-top: 16px; line-height: 1.6; }
  </style>
</head>
<body>
  <p class="brand">Memory ENEAM</p>
  <p class="muted">Récépissé officiel de dépôt numérique</p>
  <div class="card">
    <div class="label">Numéro de référence</div>
    <div class="reference">{{ $memoir->reference }}</div>
    <div class="label">Étudiant</div>
    <div class="value">{{ $memoir->depositor->name }} · {{ $memoir->depositor->matricule }}</div>
    <div class="label">Filière</div>
    <div class="value">{{ $memoir->filiere->name }}</div>
    <div class="label">Titre du mémoire</div>
    <div class="value">{{ $memoir->title }}</div>
    <div class="label">Année académique</div>
    <div class="value">{{ $memoir->academicYear->label }}</div>
    <div class="label">Date et heure du dépôt</div>
    <div class="value">{{ $memoir->submitted_at?->format('d/m/Y à H:i') }}</div>
    <div class="status">Statut : Soumis</div>
  </div>
  <p class="note">Ce récépissé confirme le dépôt numérique du mémoire. Présentez-le à la bibliothèque de l’ENEAM avec l’exemplaire papier afin que les deux versions puissent être comparées.</p>
</body>
</html>
