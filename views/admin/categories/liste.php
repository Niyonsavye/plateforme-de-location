<h2>Gestion des Catégories</h2>

<a href="?page=admin&action=creer" class="btn btn-success mb-3">+ Nouvelle catégorie</a>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Description</th>
                <th>Annonces</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($categories) && count($categories) > 0): ?>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($cat['nom']); ?></strong></td>
                        <td><?php echo htmlspecialchars(substr($cat['description'] ?? '', 0, 50)); ?></td>
                        <td>
                            <?php echo $categorie_model->compterAnnonces($cat['id']); ?>
                        </td>
                        <td>
                            <a href="?page=admin&action=editer&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning">Éditer</a>
                            <a href="?page=admin&action=supprimer&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune catégorie</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
