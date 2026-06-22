<div class="row mb-4">
    <div class="col-md-6">
        <h2>Annonces disponibles</h2>
    </div>
    <div class="col-md-6">
        <form method="GET" action="?page=annonces&action=recherche" class="d-flex gap-2">
            <input type="hidden" name="page" value="annonces">
            <input type="hidden" name="action" value="recherche">
            <input type="text" class="form-control" placeholder="Rechercher une annonce..." name="terme" value="<?php echo isset($terme_recherche) ? htmlspecialchars($terme_recherche) : ''; ?>">
            <button type="submit" class="btn btn-primary">🔍</button>
        </form>
    </div>
</div>

<?php if (isset($categories)): ?>
<div class="mb-4">
    <h5>Filtrer par catégorie:</h5>
    <div class="btn-group" role="group">
        <a href="?page=annonces" class="btn btn-outline-secondary <?php echo !isset($categorie_selectionnee) || !$categorie_selectionnee ? 'active' : ''; ?>">Toutes</a>
        <?php foreach ($categories as $cat): ?>
            <a href="?page=annonces&categorie=<?php echo $cat['id']; ?>" class="btn btn-outline-secondary <?php echo isset($categorie_selectionnee) && $categorie_selectionnee == $cat['id'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['nom']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <?php if (isset($annonces) && count($annonces) > 0): ?>
        <?php foreach ($annonces as $annonce): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($annonce['titre']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($annonce['description']), 0, 100); ?>...</p>
                        
                        <p class="text-muted small">
                            <strong><?php echo htmlspecialchars($annonce['adresse']); ?></strong>
                        </p>
                        
                        <p class="text-primary">
                            <strong><?php echo number_format($annonce['prix_par_jour'], 2); ?>€/jour</strong>
                        </p>
                        
                        <p class="text-warning">
                            ⭐ 
                            <?php 
                            if (isset($annonce['note_moyenne'])) {
                                echo $annonce['note_moyenne'] > 0 ? $annonce['note_moyenne'] . ' (' . $annonce['nombre_avis'] . ' avis)' : 'Pas d\'avis';
                            }
                            ?>
                        </p>
                        
                        <a href="?page=annonces&action=detail&id=<?php echo $annonce['id']; ?>" class="btn btn-primary btn-sm">Voir détails</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <p class="alert alert-info">Aucune annonce trouvée</p>
        </div>
    <?php endif; ?>
</div>
