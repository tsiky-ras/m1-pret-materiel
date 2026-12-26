<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$erreurs = [];

$id = (int) ($_GET['id'] ?? 0);
$date_retour = date('Y-m-d');

$stmt = $pdo->prepare('SELECT prets.*, equipements.reference, equipements.designation
                       FROM prets
                       JOIN equipements ON equipements.id = prets.equipement_id
                       WHERE prets.equipement_id = ? AND prets.date_retour_effective IS NULL');
$stmt->execute([$id]);
$pret = $stmt->fetch();

if ($pret === false) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_retour = $_POST['date_retour'] ?? '';

    if ($date_retour === '') {
        $erreurs[] = 'La date de retour est obligatoire.';
    } elseif ($date_retour < $pret['date_sortie']) {
        $erreurs[] = 'Le retour ne peut pas être avant la sortie.';
    }

    if (count($erreurs) === 0) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $stmt->execute([$date_retour, $pret['id']]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $stmt->execute([$id]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        header('Location: detail.php?id=' . $id);
        exit;
    }
}

$titre = "Retour d'équipement";
$page = 'retour';
include __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2 class="mb-3">Retour d'équipement</h2>

    <?php if ($pret === false): ?>
      <div class="alert alert-danger">Aucun prêt en cours pour cet équipement.</div>
      <a href="liste.php">Retour à la liste</a>
    <?php else: ?>
      <?php if (count($erreurs) > 0): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <p><?= e($pret['reference']) ?> - <?= e($pret['designation']) ?>, emprunté par <?= e($pret['emprunteur']) ?> le <?= e($pret['date_sortie']) ?></p>

      <form action="retour.php?id=<?= $id ?>" method="post">
        <div class="mb-3">
          <label class="form-label" for="date_retour">Date de retour</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" required value="<?= e($date_retour) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer le retour</button>
      </form>
    <?php endif; ?>
  </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
