<div class="content-card">
  <div class="card-head"><h5><i class="bi bi-calendar-plus me-2"></i>Ajouter une reservation</h5></div>
  <div class="card-body-custom">
    <div class="form-section-title">Informations de la reservation</div>
    <form method="post" action="index.php?page=reservations&action=create">
      <?php require __DIR__ . '/form.php'; ?>
    </form>
  </div>
</div>
