<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Nom <span class="text-danger">*</span></label>
    <input type="text" name="nom" class="form-control" value="<?= e($client['nom']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Prenom <span class="text-danger">*</span></label>
    <input type="text" name="prenom" class="form-control" value="<?= e($client['prenom']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Telephone <span class="text-danger">*</span></label>
    <input type="text" name="telephone" class="form-control" value="<?= e($client['telephone']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Nationalite <span class="text-danger">*</span></label>
    <input type="text" name="nationalite" class="form-control" value="<?= e($client['nationalite']) ?>" required>
  </div>
</div>
<div class="d-flex gap-2">
  <button type="submit" class="btn-primary-custom"><i class="bi bi-save"></i> Enregistrer</button>
  <a href="index.php?page=clients" class="btn-secondary-custom">Annuler</a>
</div>
