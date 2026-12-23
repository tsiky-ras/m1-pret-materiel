<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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
                        <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                    </li>
                </ul>
                <button id="btn-theme" type="button" class="btn btn-outline-secondary btn-sm ms-lg-3">Mode sombre</button>
            </div>
        </div>
   </nav>
  </header>

  <main class="container my-4">
    <h2 class="mb-3">Équipements</h2>
    <table class="table table-striped table-hover"> 
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($equipements as $eq):
        if ($eq['etat'] === 'Disponible') {
            $classe = 'bg-success';
        } elseif ($eq['etat'] === 'Prêté') {
            $classe = 'bg-warning text-dark';
        } else {
            $classe = 'bg-danger';
        }
      ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= $classe ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
        </tr>
      <?php endforeach;?>
      <?php if (count($equipements) === 0): ?>
        <tr><td colspan="4" class="text-center">Aucun équipement trouvé.</td></tr>
      <?php endif; ?>
    </tbody>

    </table>
</main>

  <footer class="container border-top py-3 mt-4 text-center text-body-secondary">
      <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
