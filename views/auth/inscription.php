<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">S'inscrire</h2>
        
        <form method="POST" action="?page=auth&action=inscription" class="needs-validation">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <div class="mb-3">
                <label for="role" class="form-label">Type de compte</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="locataire">Locataire</option>
                    <option value="proprietaire">Propriétaire</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                <small class="text-muted">Minimum 6 caractères</small>
            </div>
            
            <div class="mb-3">
                <label for="mot_de_passe_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
            </div>
            
            <button type="submit" class="btn btn-success w-100">S'inscrire</button>
            
            <p class="mt-3 text-center">
                Vous avez déjà un compte? <a href="?page=auth&action=connexion">Connectez-vous</a>
            </p>
        </form>
    </div>
</div>
