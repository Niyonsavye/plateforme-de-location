<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Créer une nouvelle annonce</h2>
        
        <form method="POST" action="?page=annonces&action=creer" class="mt-4">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre de l'annonce</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <input type="text" class="form-control" id="adresse" name="adresse" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="prix_par_jour" class="form-label">Prix par jour (€)</label>
                    <input type="number" class="form-control" id="prix_par_jour" name="prix_par_jour" step="0.01" min="0" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="categorie_id" class="form-label">Catégorie</label>
                    <select class="form-select" id="categorie_id" name="categorie_id" required>
                        <option value="">Sélectionner une catégorie</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['nom']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-success">Créer l'annonce</button>
                <a href="?page=annonces&action=mes_annonces" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
