<div class="content-card">
  <div class="card-head"><h5><i class="bi bi-pencil-square me-2"></i>Modifier la chambre</h5></div>
  <div class="card-body-custom">
    <div class="form-section-title">Informations a modifier</div>
    <form method="post" action="index.php?page=chambres&action=edit&id=<?= e($chambre['id']) ?>">
      <?php require __DIR__ . '/form.php'; ?>
    </form>
  </div>
</div>
