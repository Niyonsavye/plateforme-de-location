<?php if (isset($annonce)): ?>
<div class="row">
    <div class="col-md-8">
        <h2><?php echo htmlspecialchars($annonce['titre']); ?></h2>
        
        <p class="text-muted mb-3">
            📍 <?php echo htmlspecialchars($annonce['adresse']); ?>
        </p>
        
        <div class="alert alert-info">
            <strong>Propriétaire:</strong> <?php echo htmlspecialchars($annonce['prenom'] . ' ' . $annonce['nom']); ?>
        </div>
        
        <h4 class="mt-4">Description</h4>
        <p><?php echo nl2br(htmlspecialchars($annonce['description'])); ?></p>
        
        <h4 class="mt-4">Avis et commentaires</h4>
        
        <?php if (isset($stats_avis) && $stats_avis['total'] > 0): ?>
            <div class="alert alert-light border">
                <p>
                    <strong>Note moyenne:</strong> 
                    ⭐ <?php echo $stats_avis['moyenne']; ?>/5 
                    (<?php echo $stats_avis['total']; ?> avis)
                </p>
            </div>
        <?php else: ?>
            <p class="text-muted">Aucun avis pour le moment</p>
        <?php endif; ?>
        
        <div class="mt-3">
            <?php if (isset($avis_list) && count($avis_list) > 0): ?>
                <?php foreach ($avis_list as $a): ?>
                    <div class="card mb-2">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2">
                                <?php echo htmlspecialchars($a['prenom'] . ' ' . $a['nom']); ?> 
                                - ⭐ <?php echo $a['note']; ?>/5
                            </h6>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($a['commentaire'])); ?></p>
                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($a['date_publication'])); ?></small>
                            
                            <?php if (estConnecte() && ($_SESSION['utilisateur_id'] == $a['locataire_id'] || $_SESSION['role'] === 'admin')): ?>
                                <a href="?page=avis&action=supprimer&id=<?php echo $a['id']; ?>&annonce_id=<?php echo $annonce['id']; ?>" 
                                   class="btn btn-sm btn-danger ms-2" onclick="return confirm('Supprimer cet avis?')">Supprimer</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if (estConnecte() && $_SESSION['role'] === 'locataire'): ?>
            <a href="?page=avis&action=ajouter&annonce_id=<?php echo $annonce['id']; ?>" class="btn btn-warning mt-3">Ajouter un avis</a>
        <?php endif; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card sticky-top">
            <div class="card-body">
                <h5 class="card-title">Détails de l'annonce</h5>
                
                <p>
                    <strong>Prix:</strong><br>
                    <span class="fs-5 text-primary"><?php echo number_format($annonce['prix_par_jour'], 2); ?>€ par jour</span>
                </p>
                
                <p>
                    <strong>Catégorie:</strong><br>
                    <?php echo isset($annonce['categorie_nom']) ? htmlspecialchars($annonce['categorie_nom']) : 'Non spécifiée'; ?>
                </p>
                
                <p>
                    <strong>Statut:</strong><br>
                    <?php echo $annonce['disponible'] ? '<span class="badge bg-success">Disponible</span>' : '<span class="badge bg-danger">Non disponible</span>'; ?>
                </p>
                
                <?php if (estConnecte() && $_SESSION['role'] === 'locataire' && $annonce['disponible']): ?>
                    <a href="?page=reservations&action=creer&annonce_id=<?php echo $annonce['id']; ?>" class="btn btn-success w-100 mt-3">Réserver maintenant</a>
                <?php elseif (!estConnecte() && $annonce['disponible']): ?>
                    <a href="?page=auth&action=connexion" class="btn btn-success w-100 mt-3">Se connecter pour réserver</a>
                <?php elseif (!$annonce['disponible']): ?>
                    <button class="btn btn-secondary w-100 mt-3" disabled>Non disponible</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">Annonce non trouvée</div>
<?php endif; ?>
