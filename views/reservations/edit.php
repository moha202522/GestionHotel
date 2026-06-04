<div class="content-card">
  <div class="card-head"><h5><i class="bi bi-pencil-square me-2"></i>Modifier la reservation</h5></div>
  <div class="card-body-custom">
    <div class="form-section-title">Informations a modifier</div>
    <form method="post" action="index.php?page=reservations&action=edit&id=<?= e($reservation['id']) ?>">
      <?php require __DIR__ . '/form.php'; ?>
    </form>
  </div>
</div>
