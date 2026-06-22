<?php if (isset($categorie)): ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Éditer la catégorie</h2>
        
        <form method="POST" action="?page=admin&action=editer&id=<?php echo $categorie['id']; ?>" class="mt-4">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($categorie['nom']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($categorie['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Sauvegarder</button>
                <a href="?page=admin&action=categories" class="btn btn-secondary">Annuler</a>
                <a href="?page=admin&action=supprimer&id=<?php echo $categorie['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">Catégorie non trouvée</div>
<?php endif; ?>
