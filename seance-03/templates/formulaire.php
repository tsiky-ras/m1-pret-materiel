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

<form action="<?= url('/prets/nouveau') ?>" method="post">
  <div class="mb-3">
    <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
    <input class="form-control" type="text" id="emprunteur" name="emprunteur" required value="<?= e($saisie['emprunteur']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label" for="email">E-mail</label>
    <input class="form-control" type="email" id="email" name="email" required value="<?= e($saisie['email']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label" for="equipement">Équipement</label>
    <select class="form-select" id="equipement" name="equipement" required>
      <?php foreach ($equipements as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $saisie['equipement'] ? 'selected' : '' ?>><?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label" for="date_sortie">Date de sortie</label>
      <input class="form-control" type="date" id="date_sortie" name="date_sortie" required value="<?= e($saisie['date_sortie']) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label" for="date_retour">Retour prévu</label>
      <input class="form-control" type="date" id="date_retour" name="date_retour" required value="<?= e($saisie['date_retour']) ?>">
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label" for="remarques">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
