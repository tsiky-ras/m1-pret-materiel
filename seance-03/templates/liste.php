<h2 class="mb-3">Équipements</h2>
<form action="<?= url('/equipements') ?>" method="get">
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
    <?php foreach ($equipements as $eq): ?>
      <tr>
        <td><?= e($eq['reference']) ?></td>
        <td><?= e($eq['designation']) ?></td>
        <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (count($equipements) === 0): ?>
      <tr><td colspan="4" class="text-center">Aucun équipement trouvé.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
