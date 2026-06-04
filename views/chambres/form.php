<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Numero <span class="text-danger">*</span></label>
    <input type="text" name="numero" class="form-control" value="<?= e($chambre['numero']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Type de chambre <span class="text-danger">*</span></label>
    <input type="text" name="type_chambre" class="form-control" value="<?= e($chambre['type_chambre']) ?>" placeholder="Simple, Double, Suite" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Prix par nuit <span class="text-danger">*</span></label>
    <input type="number" name="prix_nuit" class="form-control" min="0" step="0.01" value="<?= e($chambre['prix_nuit']) ?>" required>
  </div>
</div>
<div class="alert alert-info">
  Le statut de la chambre est mis a jour automatiquement selon les reservations en cours.
</div>
<div class="d-flex gap-2">
  <button type="submit" class="btn-primary-custom"><i class="bi bi-save"></i> Enregistrer</button>
  <a href="index.php?page=chambres" class="btn-secondary-custom">Annuler</a>
</div>
