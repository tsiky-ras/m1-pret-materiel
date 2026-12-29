<?php
$sur_equipements = str_starts_with(chemin_courant(), '/equipements');
$sur_retards = chemin_courant() === '/prets/retards';
$sur_prets = str_starts_with(chemin_courant(), '/prets') && !$sur_retards;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $sur_equipements ? 'active' : '' ?>" <?= $sur_equipements ? 'aria-current="page"' : '' ?> href="<?= url('/equipements') ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $sur_prets ? 'active' : '' ?>" <?= $sur_prets ? 'aria-current="page"' : '' ?> href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $sur_retards ? 'active' : '' ?>" <?= $sur_retards ? 'aria-current="page"' : '' ?> href="<?= url('/prets/retards') ?>">Retards</a>
            </li>
          </ul>
          <button id="btn-theme" type="button" class="btn btn-outline-secondary btn-sm ms-lg-3">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
<?= $contenu ?>
  </main>

  <footer class="container border-top py-3 mt-4 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= url('/js/theme.js') ?>"></script>
</body>
</html>
