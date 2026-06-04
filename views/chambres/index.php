<div class="content-card">
  <div class="card-head">
    <h5><i class="bi bi-door-open me-2"></i>Liste des chambres</h5>
    <a href="index.php?page=chambres&action=create" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Ajouter</a>
  </div>
  <div class="table-responsive">
    <table class="custom-table">
      <thead><tr><th>#</th><th>Numero</th><th>Type</th><th>Prix nuit</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($chambres as $chambre): ?>
          <tr>
            <td><?= e($chambre['id']) ?></td>
            <td><?= e($chambre['numero']) ?></td>
            <td><?= e($chambre['type_chambre']) ?></td>
            <td><?= e(formatMoney($chambre['prix_nuit'])) ?></td>
            <td>
              <span class="badge-status <?= $chambre['statut'] === 'Disponible' ? 'text-bg-success' : 'text-bg-warning' ?>">
                <?= e(chambreStatutLabel($chambre['statut'])) ?>
              </span>
            </td>
            <td>
              <div class="table-actions">
                <a class="btn btn-sm btn-outline-primary" href="index.php?page=chambres&action=edit&id=<?= e($chambre['id']) ?>"><i class="bi bi-pencil"></i></a>
                <a class="btn btn-sm btn-outline-danger" href="index.php?page=chambres&action=delete&id=<?= e($chambre['id']) ?>" onclick="return confirm('Supprimer cette chambre ?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($chambres)): ?>
          <tr><td colspan="6" class="text-center text-muted">Aucune chambre enregistree.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
