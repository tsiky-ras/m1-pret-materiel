<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($titre) ?> | Prêt de matériel</title>
</head>
<body>
  <header>
   <nav class="navbar navbar-expand-lg bg-body-tertiary">        
    <div class="container">
            <a class="navbar-brand" href="index.html">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" <?= $page === 'liste' ? 'aria-current="page"' : '' ?> href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" <?= $page === 'formulaire' ? 'aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
              <button id="btn-theme" type="button" class="btn btn-outline-secondary btn-sm ms-lg-3">Mode sombre</button>
            </div>
        </div>
   </nav>
  </header>
