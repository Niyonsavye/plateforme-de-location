<h2>Mes réservations</h2>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Annonce</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Prix total</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($reservations) && count($reservations) > 0): ?>
                <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td>
                            <a href="?page=annonces&action=detail&id=<?php echo $res['annonce_id']; ?>">
                                <?php echo htmlspecialchars($res['titre']); ?>
                            </a>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($res['date_debut'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($res['date_fin'])); ?></td>
                        <td><?php echo number_format($res['prix_total'], 2); ?>€</td>
                        <td>
                            <?php
                            $statut_badges = [
                                'en_attente' => 'warning',
                                'confirme' => 'success',
                                'annule' => 'danger',
                                'termine' => 'secondary'
                            ];
                            $badge_class = $statut_badges[$res['statut']] ?? 'primary';
                            ?>
                            <span class="badge bg-<?php echo $badge_class; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $res['statut'])); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?page=reservations&action=detail&id=<?php echo $res['id']; ?>" class="btn btn-sm btn-info">Détails</a>
                            <?php if ($res['statut'] !== 'annule' && $res['statut'] !== 'termine'): ?>
                                <a href="?page=reservations&action=annuler&id=<?php echo $res['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Annuler cette réservation?')">Annuler</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Vous n'avez pas de réservations. <a href="?page=annonces">Voir les annonces</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
