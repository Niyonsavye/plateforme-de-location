<h2>Mes annonces</h2>

<a href="?page=annonces&action=creer" class="btn btn-success mb-3">+ Créer une nouvelle annonce</a>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Adresse</th>
                <th>Prix/jour</th>
                <th>Avis</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($annonces) && count($annonces) > 0): ?>
                <?php foreach ($annonces as $annonce): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($annonce['titre']); ?></td>
                        <td><?php echo htmlspecialchars($annonce['adresse']); ?></td>
                        <td><?php echo number_format($annonce['prix_par_jour'], 2); ?>€</td>
                        <td>
                            ⭐ <?php echo $annonce['note_moyenne'] > 0 ? $annonce['note_moyenne'] . ' (' . $annonce['nombre_avis'] . ')' : 'Aucun'; ?>
                        </td>
                        <td>
                            <?php echo $annonce['disponible'] ? '<span class="badge bg-success">Disponible</span>' : '<span class="badge bg-danger">Non disponible</span>'; ?>
                        </td>
                        <td>
                            <a href="?page=annonces&action=detail&id=<?php echo $annonce['id']; ?>" class="btn btn-sm btn-info">Voir</a>
                            <a href="?page=annonces&action=editer&id=<?php echo $annonce['id']; ?>" class="btn btn-sm btn-warning">Éditer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Vous n'avez pas encore d'annonces. <a href="?page=annonces&action=creer">Créer une annonce</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
