<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-4">
    <div class="stat-card gold">
      <div class="stat-icon gold"><i class="bi bi-cash-coin"></i></div>
      <div><div class="stat-label">Recettes</div><div class="stat-value"><?= e(formatMoney($recettes)) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-4">
    <div class="stat-card green">
      <div class="stat-icon green"><i class="bi bi-clock-history"></i></div>
      <div><div class="stat-label">Reservations en cours</div><div class="stat-value"><?= e(count($reservationsEnCours)) ?></div></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="content-card">
      <div class="card-head">
        <h5><i class="bi bi-bar-chart me-2"></i>Chambres les plus utilisees</h5>
      </div>
      <div class="table-responsive">
        <table class="custom-table">
          <thead><tr><th>Chambre</th><th>Type</th><th>Nombre de reservations</th></tr></thead>
          <tbody>
            <?php foreach ($chambresPlusUtilisees as $chambre): ?>
              <tr>
                <td><?= e($chambre['numero']) ?></td>
                <td><?= e($chambre['type_chambre']) ?></td>
                <td><?= e($chambre['total_reservations']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($chambresPlusUtilisees)): ?>
              <tr><td colspan="3" class="text-center text-muted">Aucune chambre trouvee.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="content-card">
      <div class="card-head">
        <h5><i class="bi bi-calendar-check me-2"></i>Reservations en cours</h5>
      </div>
      <div class="table-responsive">
        <table class="custom-table">
          <thead><tr><th>Client</th><th>Chambre</th><th>Depart</th><th>Paye</th></tr></thead>
          <tbody>
            <?php foreach ($reservationsEnCours as $reservation): ?>
              <tr>
                <td><?= e($reservation['prenom'] . ' ' . $reservation['nom']) ?></td>
                <td><?= e($reservation['numero']) ?></td>
                <td><?= e(formatDateFr($reservation['date_depart'])) ?></td>
                <td><?= e(formatMoney($reservation['montant_paye'])) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($reservationsEnCours)): ?>
              <tr><td colspan="4" class="text-center text-muted">Aucune reservation en cours.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
