<div class="content-card">
  <div class="card-head"><h5><i class="bi bi-person-plus me-2"></i>Ajouter un client</h5></div>
  <div class="card-body-custom">
    <div class="form-section-title">Informations du client</div>
    <form method="post" action="index.php?page=clients&action=create">
      <?php require __DIR__ . '/form.php'; ?>
    </form>
  </div>
</div>
