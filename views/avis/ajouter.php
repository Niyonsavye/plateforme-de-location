<?php if (isset($annonce)): ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Ajouter un avis pour "<?php echo htmlspecialchars($annonce['titre']); ?>"</h2>
        
        <form method="POST" action="?page=avis&action=ajouter&annonce_id=<?php echo $annonce['id']; ?>" class="mt-4">
            <div class="mb-3">
                <label for="note" class="form-label">Note (1 à 5 étoiles)</label>
                <select class="form-select" id="note" name="note" required>
                    <option value="">Sélectionner une note</option>
                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                    <option value="4">⭐⭐⭐⭐ Très bon</option>
                    <option value="3">⭐⭐⭐ Bon</option>
                    <option value="2">⭐⭐ Moyen</option>
                    <option value="1">⭐ Mauvais</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="commentaire" class="form-label">Commentaire</label>
                <textarea class="form-control" id="commentaire" name="commentaire" rows="5" placeholder="Partagez votre expérience..."></textarea>
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Soumettre l'avis</button>
                <a href="?page=annonces&action=detail&id=<?php echo $annonce['id']; ?>" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">Annonce non trouvée</div>
<?php endif; ?>
