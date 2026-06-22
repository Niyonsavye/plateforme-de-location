<?php if (isset($utilisateur)): ?>
<div class="row">
    <div class="col-md-8">
        <h2>Mon Profil</h2>
        
        <ul class="nav nav-tabs mt-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="infos-tab" data-bs-toggle="tab" data-bs-target="#infos" type="button" role="tab">
                    Informations personnelles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="mdp-tab" data-bs-toggle="tab" data-bs-target="#mdp" type="button" role="tab">
                    Mot de passe
                </button>
            </li>
        </ul>
        
        <div class="tab-content mt-3">
            <!-- Tab Informations -->
            <div class="tab-pane fade show active" id="infos" role="tabpanel">
                <form method="POST" action="?page=profil">
                    <input type="hidden" name="action_profil" value="update">
                    
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($utilisateur['nom']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo htmlspecialchars($utilisateur['prenom']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($utilisateur['email']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <p class="form-control-plaintext">
                            <?php 
                            $roles = [
                                'locataire' => 'Locataire',
                                'proprietaire' => 'Propriétaire',
                                'admin' => 'Administrateur'
                            ];
                            echo $roles[$utilisateur['role']] ?? $utilisateur['role'];
                            ?>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date d'inscription</label>
                        <p class="form-control-plaintext">
                            <?php echo date('d/m/Y', strtotime($utilisateur['date_inscription'])); ?>
                        </p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
                </form>
            </div>
            
            <!-- Tab Mot de passe -->
            <div class="tab-pane fade" id="mdp" role="tabpanel">
                <form method="POST" action="?page=profil">
                    <input type="hidden" name="action_profil" value="mdp">
                    
                    <div class="mb-3">
                        <label for="ancien_mdp" class="form-label">Ancien mot de passe</label>
                        <input type="password" class="form-control" id="ancien_mdp" name="ancien_mdp" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nouveau_mdp" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="nouveau_mdp" name="nouveau_mdp" required>
                        <small class="text-muted">Minimum 6 caractères</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control" id="confirmation" name="confirmation" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">Profil non trouvé</div>
<?php endif; ?>
