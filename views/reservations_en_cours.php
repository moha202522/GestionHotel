<div class="content-card">
  <div class="card-head">
    <h5><i class="bi bi-clock-history me-2"></i>Reservations en cours</h5>
    <a href="index.php?page=reservations&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Ajouter</a>
  </div>
  <div class="table-responsive">
    <table class="custom-table">
      <thead><tr><th>#</th><th>Client</th><th>Chambre reservee</th><th>Arrivee</th><th>Depart</th><th>Total</th><th>Paye</th></tr></thead>
      <tbody>
        <?php foreach ($reservations as $reservation): ?>
          <tr>
            <td><?= e($reservation['id']) ?></td>
            <td><?= e($reservation['prenom'] . ' ' . $reservation['nom']) ?></td>
            <td><?= e($reservation['numero'] . ' - ' . $reservation['type_chambre']) ?></td>
            <td><?= e(formatDateFr($reservation['date_arrivee'])) ?></td>
            <td><?= e(formatDateFr($reservation['date_depart'])) ?></td>
            <td><?= e(formatMoney($reservation['montant_total'])) ?></td>
            <td><?= e(formatMoney($reservation['montant_paye'])) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($reservations)): ?>
          <tr><td colspan="7" class="text-center text-muted">Aucune reservation en cours.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
