<?php if (isset($reservation)): ?>
<div class="row">
    <div class="col-md-8">
        <h2>Détail de la réservation #<?php echo $reservation['id']; ?></h2>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="?page=annonces&action=detail&id=<?php echo $reservation['annonce_id']; ?>">
                        <?php echo htmlspecialchars($reservation['titre']); ?>
                    </a>
                </h5>
                
                <p>
                    <strong>Locataire:</strong> <?php echo htmlspecialchars($reservation['nom'] . ' ' . $reservation['prenom']); ?>
                </p>
                
                <p>
                    <strong>Date début:</strong> <?php echo date('d/m/Y', strtotime($reservation['date_debut'])); ?>
                </p>
                
                <p>
                    <strong>Date fin:</strong> <?php echo date('d/m/Y', strtotime($reservation['date_fin'])); ?>
                </p>
                
                <p>
                    <strong>Prix par jour:</strong> <?php echo number_format($reservation['prix_par_jour'], 2); ?>€
                </p>
                
                <p>
                    <strong>Prix total:</strong> <span class="text-primary fs-5"><?php echo number_format($reservation['prix_total'], 2); ?>€</span>
                </p>
                
                <?php
                $statut_badges = [
                    'en_attente' => 'warning',
                    'confirme' => 'success',
                    'annule' => 'danger',
                    'termine' => 'secondary'
                ];
                $badge_class = $statut_badges[$reservation['statut']] ?? 'primary';
                ?>
                <p>
                    <strong>Statut:</strong> 
                    <span class="badge bg-<?php echo $badge_class; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $reservation['statut'])); ?>
                    </span>
                </p>
                
                <p>
                    <strong>Date de création:</strong> <?php echo date('d/m/Y H:i', strtotime($reservation['date_creation'])); ?>
                </p>
                
                <?php if (estConnecte() && $reservation['proprietaire_id'] === $_SESSION['utilisateur_id'] && $reservation['statut'] === 'en_attente'): ?>
                    <div class="mt-3">
                        <a href="?page=reservations&action=confirmer&id=<?php echo $reservation['id']; ?>" class="btn btn-success">Confirmer</a>
                        <a href="?page=reservations&action=annuler&id=<?php echo $reservation['id']; ?>" class="btn btn-danger">Refuser</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-danger">Réservation non trouvée</div>
<?php endif; ?>
