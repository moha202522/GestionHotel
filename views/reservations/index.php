<div class="content-card">
  <div class="card-head">
    <h5><i class="bi bi-calendar-check me-2"></i>Liste des reservations</h5>
    <a href="index.php?page=reservations&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Ajouter</a>
  </div>
  <div class="table-responsive">
    <table class="custom-table">
      <thead><tr><th>#</th><th>Client</th><th>Chambre</th><th>Arrivee</th><th>Depart</th><th>Total</th><th>Paye</th><th>Statut</th><th>Actions</th></tr></thead>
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
            <td><span class="badge-status text-bg-info"><?= e(reservationStatutLabel($reservation['statut'])) ?></span></td>
            <td>
              <div class="table-actions">
                <?php if (!in_array($reservation['statut'], ['Terminee', 'Annulee'], true)): ?>
                  <a class="btn btn-sm btn-outline-success" href="index.php?page=reservations&action=terminer&id=<?= e($reservation['id']) ?>" onclick="return confirm('Terminer cette reservation ?')"><i class="bi bi-check2-circle"></i></a>
                <?php endif; ?>
                <a class="btn btn-sm btn-outline-primary" href="index.php?page=reservations&action=edit&id=<?= e($reservation['id']) ?>"><i class="bi bi-pencil"></i></a>
                <a class="btn btn-sm btn-outline-danger" href="index.php?page=reservations&action=delete&id=<?= e($reservation['id']) ?>" onclick="return confirm('Supprimer cette reservation ?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($reservations)): ?>
          <tr><td colspan="9" class="text-center text-muted">Aucune reservation enregistree.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
