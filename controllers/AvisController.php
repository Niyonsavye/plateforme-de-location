<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Avis.php';
require_once __DIR__ . '/../models/Annonce.php';
require_once __DIR__ . '/../includes/session.php';

$avis_model = new Avis($pdo);
$annonce_model = new Annonce($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$avis_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$annonce_id = isset($_GET['annonce_id']) ? intval($_GET['annonce_id']) : null;

switch ($action) {
    case 'ajouter':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        
        if (!$annonce_id) {
            afficherMessage('Annonce non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=annonces');
        }

        $annonce = $annonce_model->obtenirParId($annonce_id);
        if (!$annonce) {
            afficherMessage('Annonce non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=annonces');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $note = intval($_POST['note'] ?? 0);
            $commentaire = htmlspecialchars($_POST['commentaire'] ?? '');

            if ($note < 1 || $note > 5) {
                afficherMessage('La note doit être entre 1 et 5', 'error');
            } else {
                $resultat = $avis_model->ajouter($annonce_id, $_SESSION['utilisateur_id'], $note, $commentaire);
                if ($resultat['success']) {
                    afficherMessage('Avis ajouté avec succès', 'success');
                    rediriger('/plateforme_location/public/?page=annonces&action=detail&id=' . $annonce_id);
                } else {
                    afficherMessage($resultat['message'], 'error');
                }
            }
        }
        break;

    case 'supprimer':
        if (!estConnecte() || !$avis_id) {
            rediriger('/plateforme_location/public/?page=annonces');
        }

        $avis = $avis_model->obtenirParId($avis_id);
        if (!$avis || ($avis['locataire_id'] !== $_SESSION['utilisateur_id'] && $_SESSION['role'] !== 'admin')) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=annonces');
        }

        if ($avis_model->supprimer($avis_id)) {
            afficherMessage('Avis supprimé', 'success');
        } else {
            afficherMessage('Erreur lors de la suppression', 'error');
        }
        
        rediriger('/plateforme_location/public/?page=annonces&action=detail&id=' . $avis['annonce_id']);
        break;
}
