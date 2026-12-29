<h2 class="mb-3">Détails de l'équipement</h2>
<a href="<?= url('/equipements') ?>" class="d-inline-block mb-3">Retour à la liste</a>

<?php if (count($erreurs) > 0): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($erreurs as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-center gap-2 mb-3">
      <h5 class="card-title mb-0"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h5>
      <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </div>

    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
    <?php endif; ?>

    <?php if ($pret_en_cours !== null): ?>
      <form action="<?= url('/prets/' . (int) $pret_en_cours['id'] . '/retour') ?>" method="post">
        <label class="form-label" for="date_retour">Date de retour</label>
        <input class="form-control mb-3" type="date" id="date_retour" name="date_retour" required value="<?= e($date_retour) ?>">
        <button type="submit" class="btn btn-primary">Enregistrer le retour</button>
      </form>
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
