<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Connexion</h2>
        
        <form method="POST" action="?page=auth&action=connexion" class="needs-validation">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            
            <p class="mt-3 text-center">
                Pas encore de compte? <a href="?page=auth&action=inscription">S'inscrire</a>
            </p>
        </form>
    </div>
</div>
