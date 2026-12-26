<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$stmt->execute(['q' => '%' . $q . '%']);
$equipements = $stmt->fetchAll();

$titre = 'Équipements';
$page = 'liste';
include __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2 class="mb-3">Équipements</h2>
    <form action="liste.php" method="get">
      <div class="input-group mb-3">
        <input type="text" name="q" class="form-control" placeholder="Rechercher une désignation..." value="<?= e($q) ?>">
        <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
      </div>
    </form>    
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

<?php include __DIR__ . '/inc/footer.php'; ?>
