<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Créer une catégorie</h2>
        
        <form method="POST" action="?page=admin&action=creer" class="mt-4">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-success">Créer</button>
                <a href="?page=admin&action=categories" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
