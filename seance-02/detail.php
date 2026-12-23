<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();  

$prets = [];
$classe = '';

if ($equipement === false) {
    http_response_code(404);
} else {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    if ($equipement['etat'] === 'Disponible') {
        $classe = 'bg-success';
    } elseif ($equipement['etat'] === 'Prêté') {
        $classe = 'bg-warning text-dark';
    } else {
        $classe = 'bg-danger';
    }
}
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
                        <a class="nav-link"  href="formulaire.html">Nouveau prêt</a>
                    </li>
                </ul>
                <button id="btn-theme" type="button" class="btn btn-outline-secondary btn-sm ms-lg-3">Mode sombre</button>
            </div>
        </div>
   </nav>
  </header>
    <main class="container my-4">
    <h2 class="mb-3">Détails de l'équipement</h2>
    <a href="liste.php" class="d-inline-block mb-3">Retour à la liste</a>

    <?php if ($equipement === false): ?>
        <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: ?>
        <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-3">
            <h5 class="card-title mb-0"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h5>
            <span class="badge <?= $classe ?>"><?= e($equipement['etat']) ?></span>
            </div>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
            <?php endif; ?>
        </div>
        </div>

        <h5 class="mt-4">Historique des prêts</h5>
        <ul class="list-group list-group-flush">
        <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
            <?= e($pret['emprunteur']) ?> : du <?= e($pret['date_sortie']) ?> au <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
                (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php endif; ?>
            </li>
        <?php endforeach; ?>

        <?php if (count($prets) === 0): ?>
            <li class="list-group-item">Aucun prêt pour cet équipement.</li>
        <?php endif; ?>
        </ul>
    <?php endif; ?>
    </main>
 <footer class="container border-top py-3 mt-4 text-center text-body-secondary">
      <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>