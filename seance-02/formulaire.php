<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$erreurs = []; 

$emprunteur = $email = $date_sortie = $date_retour = $remarques = '';
$equipement = (int) ($_GET['equipement'] ?? 0);  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur  = trim($_POST['emprunteur'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $equipement  = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques   = trim($_POST['remarques'] ?? '');

   
    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($date_sortie === '' || $date_retour === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement]);
    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if (count($erreurs) === 0) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                                   VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$equipement, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmt->execute([$equipement]);

            $pdo->commit();      
        } catch (PDOException $ex) {
            $pdo->rollBack();   
            throw $ex;
        }
          header('Location: detail.php?id=' . $equipement);        
      exit;
    }
}

$equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$titre = 'Nouveau prêt';
$page = 'formulaire';
include __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
      <h2 class="mb-3">Nouveau prêt</h2>
      <?php if (count($erreurs) > 0): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
      <?php endif; ?>
      <form action="#" method="post">
        <div class="mb-3">
          <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
          <input class="form-control" type="text" id="emprunteur" name="emprunteur" required value="<?= e($emprunteur) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">E-mail</label>
          <input class="form-control" type="email" id="email" name="email" required value="<?= e($email) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select" id="equipement" name="equipement" required>
              <?php foreach ($equipements as $eq):
                  $selection = '';
                  if ((int) $eq['id'] === $equipement) {
                      $selection = 'selected';
                  }
              ?>
              <option value="<?= (int) $eq['id'] ?>" <?= $selection ?>><?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
            <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
          <div class ="col-md-6 mb-3">
            <label class="form-label" for="date_sortie">Date de sortie</label>
            <input class="form-control" type="date" id="date_sortie" name="date_sortie" required value="<?= e($date_sortie) ?>">
          </div>

          <div class ="col-md-6 mb-3">
            <label class="form-label" for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" required value="<?= e($date_retour) ?>">
          </div>
        </div>      
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
      <div class="mt-3">
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
      </div>     
    </form>
  </main>
<?php include __DIR__ . '/inc/footer.php'; ?>
