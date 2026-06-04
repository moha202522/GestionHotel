<div class="content-card mb-4">
  <div class="card-head">
    <h5><i class="bi bi-search me-2"></i>Recherche client</h5>
  </div>
  <div class="card-body-custom">
    <form method="get" action="index.php" class="row g-2">
      <input type="hidden" name="page" value="clients">
      <div class="col-md-10">
        <input type="search" name="q" class="form-control" value="<?= e($keyword) ?>" placeholder="Nom, prenom, telephone ou nationalite">
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn-primary-custom justify-content-center" type="submit"><i class="bi bi-search"></i> Chercher</button>
      </div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-head">
    <h5><i class="bi bi-people me-2"></i>Liste des clients</h5>
    <a href="index.php?page=clients&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Ajouter</a>
  </div>
  <div class="table-responsive">
    <table class="custom-table">
      <thead><tr><th>#</th><th>Nom</th><th>Prenom</th><th>Telephone</th><th>Nationalite</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($clients as $client): ?>
          <tr>
            <td><?= e($client['id']) ?></td>
            <td><?= e($client['nom']) ?></td>
            <td><?= e($client['prenom']) ?></td>
            <td><?= e($client['telephone']) ?></td>
            <td><?= e($client['nationalite']) ?></td>
            <td>
              <div class="table-actions">
                <a class="btn btn-sm btn-outline-primary" href="index.php?page=clients&action=edit&id=<?= e($client['id']) ?>"><i class="bi bi-pencil"></i></a>
                <a class="btn btn-sm btn-outline-danger" href="index.php?page=clients&action=delete&id=<?= e($client['id']) ?>" onclick="return confirm('Supprimer ce client ?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($clients)): ?>
          <tr><td colspan="6" class="text-center text-muted">Aucun client trouve.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
