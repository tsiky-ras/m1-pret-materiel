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

$titre = "Détails de l'équipement";
$page = 'detail';
include __DIR__ . '/inc/header.php';
?>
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
    <?php if ($equipement['etat'] === 'Prêté'): ?>
        <a href="retour.php?id=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Enregistrer le retour</a>
    <?php endif; ?>    </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
