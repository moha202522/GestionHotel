<div class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Client <span class="text-danger">*</span></label>
    <select name="client_id" class="form-select" required>
      <option value="">-- Choisir un client --</option>
      <?php foreach ($clients as $client): ?>
        <option value="<?= e($client['id']) ?>" <?= (int) $reservation['client_id'] === (int) $client['id'] ? 'selected' : '' ?>>
          <?= e($client['prenom'] . ' ' . $client['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Chambre <span class="text-danger">*</span></label>
    <select name="chambre_id" class="form-select" required>
      <option value="">-- Choisir une chambre --</option>
      <?php foreach ($chambres as $chambre): ?>
        <option value="<?= e($chambre['id']) ?>" data-prix="<?= e($chambre['prix_nuit']) ?>" <?= (int) $reservation['chambre_id'] === (int) $chambre['id'] ? 'selected' : '' ?>>
          <?= e($chambre['numero'] . ' - ' . $chambre['type_chambre'] . ' (' . formatMoney($chambre['prix_nuit']) . ')') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Date d'arrivee <span class="text-danger">*</span></label>
    <input type="date" name="date_arrivee" class="form-control" value="<?= e(formatDateInput($reservation['date_arrivee'])) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Date de depart <span class="text-danger">*</span></label>
    <input type="date" name="date_depart" class="form-control" value="<?= e(formatDateInput($reservation['date_depart'])) ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Montant total</label>
    <input type="number" name="montant_total" class="form-control" min="0" step="0.01" value="<?= e($reservation['montant_total']) ?>" readonly>
  </div>
  <div class="col-md-4">
    <label class="form-label">Montant paye <span class="text-danger">*</span></label>
    <input type="number" name="montant_paye" class="form-control" min="0" step="0.01" value="<?= e($reservation['montant_paye']) ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Statut <span class="text-danger">*</span></label>
    <select name="statut" class="form-select" required>
      <?php foreach (['En cours', 'Terminee', 'Annulee'] as $statut): ?>
        <option value="<?= e($statut) ?>" <?= $reservation['statut'] === $statut ? 'selected' : '' ?>><?= e(reservationStatutLabel($statut)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>
<div class="d-flex gap-2">
  <button type="submit" class="btn-primary-custom"><i class="bi bi-save"></i> Enregistrer</button>
  <a href="index.php?page=reservations" class="btn-secondary-custom">Annuler</a>
</div>
<script>
  (function () {
    const form = document.currentScript.closest('form');
    const chambre = form.querySelector('[name="chambre_id"]');
    const arrivee = form.querySelector('[name="date_arrivee"]');
    const depart = form.querySelector('[name="date_depart"]');
    const total = form.querySelector('[name="montant_total"]');

    function calculer() {
      const option = chambre.options[chambre.selectedIndex];
      const prix = option ? Number(option.dataset.prix || 0) : 0;
      const d1 = arrivee.value ? new Date(arrivee.value) : null;
      const d2 = depart.value ? new Date(depart.value) : null;
      if (!prix || !d1 || !d2 || d2 <= d1) {
        total.value = '';
        return;
      }
      const nuits = Math.round((d2 - d1) / 86400000);
      total.value = (nuits * prix).toFixed(2);
    }

    chambre.addEventListener('change', calculer);
    arrivee.addEventListener('change', calculer);
    depart.addEventListener('change', calculer);
    calculer();
  })();
</script>
