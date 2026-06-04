<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-3">
    <div class="stat-card blue">
      <div class="stat-icon blue"><i class="bi bi-door-open"></i></div>
      <div><div class="stat-label">Total chambres</div><div class="stat-value"><?= e($stats['total_chambres']) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card green">
      <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
      <div><div class="stat-label">Chambres disponibles</div><div class="stat-value"><?= e($stats['chambres_disponibles']) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card red">
      <div class="stat-icon red"><i class="bi bi-person-lock"></i></div>
      <div><div class="stat-label">Chambres occupees</div><div class="stat-value"><?= e($stats['chambres_occupees']) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card gold">
      <div class="stat-icon gold"><i class="bi bi-cash-coin"></i></div>
      <div><div class="stat-label">Recettes totales</div><div class="stat-value"><?= e(formatMoney($stats['recettes_totales'])) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card blue">
      <div class="stat-icon blue"><i class="bi bi-people"></i></div>
      <div><div class="stat-label">Total clients</div><div class="stat-value"><?= e($stats['total_clients']) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card gold">
      <div class="stat-icon gold"><i class="bi bi-calendar-check"></i></div>
      <div><div class="stat-label">Total reservations</div><div class="stat-value"><?= e($stats['total_reservations']) ?></div></div>
    </div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="stat-card green">
      <div class="stat-icon green"><i class="bi bi-clock-history"></i></div>
      <div><div class="stat-label">Reservations en cours</div><div class="stat-value"><?= e($stats['reservations_en_cours']) ?></div></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="content-card">
      <div class="card-head">
        <h5><i class="bi bi-clock-history me-2"></i>Reservations en cours</h5>
        <a href="index.php?page=reservations&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Ajouter</a>
      </div>
      <div class="table-responsive">
        <table class="custom-table">
          <thead><tr><th>Client</th><th>Chambre</th><th>Arrivee</th><th>Depart</th><th>Paye</th></tr></thead>
          <tbody>
            <?php foreach (array_slice($reservationsEnCours, 0, 6) as $reservation): ?>
              <tr>
                <td><?= e($reservation['prenom'] . ' ' . $reservation['nom']) ?></td>
                <td><?= e($reservation['numero']) ?></td>
                <td><?= e(formatDateFr($reservation['date_arrivee'])) ?></td>
                <td><?= e(formatDateFr($reservation['date_depart'])) ?></td>
                <td><?= e(formatMoney($reservation['montant_paye'])) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($reservationsEnCours)): ?>
              <tr><td colspan="5" class="text-center text-muted">Aucune reservation en cours.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-head">
        <h5><i class="bi bi-bar-chart me-2"></i>Chambres les plus utilisees</h5>
      </div>
      <div class="table-responsive">
        <table class="custom-table">
          <thead><tr><th>Chambre</th><th>Type</th><th>Total</th></tr></thead>
          <tbody>
            <?php foreach (array_slice($chambresPlusUtilisees, 0, 5) as $chambre): ?>
              <tr>
                <td><?= e($chambre['numero']) ?></td>
                <td><?= e($chambre['type_chambre']) ?></td>
                <td><?= e($chambre['total_reservations']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
