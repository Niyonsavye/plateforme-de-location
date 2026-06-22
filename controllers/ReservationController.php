<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Annonce.php';
require_once __DIR__ . '/../includes/session.php';

$reservation_model = new Reservation($pdo);
$annonce_model = new Annonce($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$reservation_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$annonce_id = isset($_GET['annonce_id']) ? intval($_GET['annonce_id']) : null;

switch ($action) {
    case 'liste':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        
        if ($_SESSION['role'] === 'locataire') {
            $reservations = $reservation_model->obtenirParLocataire($_SESSION['utilisateur_id']);
        } elseif ($_SESSION['role'] === 'proprietaire') {
            $annonces = $annonce_model->obtenirParProprietaire($_SESSION['utilisateur_id']);
            $reservations = [];
            foreach ($annonces as $annonce) {
                $reservations = array_merge($reservations, $reservation_model->obtenirParAnnonce($annonce['id']));
            }
        }
        break;

    case 'creer':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        if ($_SESSION['role'] !== 'locataire') {
            afficherMessage('Seuls les locataires peuvent réserver', 'error');
            rediriger('/plateforme_location/public/');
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
            $date_debut = $_POST['date_debut'] ?? '';
            $date_fin = $_POST['date_fin'] ?? '';

            if (empty($date_debut) || empty($date_fin)) {
                afficherMessage('Dates obligatoires', 'error');
            } elseif (strtotime($date_debut) >= strtotime($date_fin)) {
                afficherMessage('La date de fin doit être après la date de début', 'error');
            } else {
                $nb_jours = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                $prix_total = $nb_jours * $annonce['prix_par_jour'];

                $resultat = $reservation_model->creer($annonce_id, $_SESSION['utilisateur_id'], $date_debut, $date_fin, $prix_total);
                if ($resultat['success']) {
                    afficherMessage('Réservation créée en attente de confirmation', 'success');
                    rediriger('/plateforme_location/public/?page=reservations');
                } else {
                    afficherMessage($resultat['message'], 'error');
                }
            }
        }
        break;

    case 'detail':
        if (!estConnecte() || !$reservation_id) {
            rediriger('/plateforme_location/public/?page=reservations');
        }

        $reservation = $reservation_model->obtenirParId($reservation_id);
        if (!$reservation) {
            afficherMessage('Réservation non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=reservations');
        }

        // Vérifier les droits d'accès
        if ($reservation['locataire_id'] !== $_SESSION['utilisateur_id'] && $reservation['proprietaire_id'] !== $_SESSION['utilisateur_id']) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=reservations');
        }
        break;

    case 'confirmer':
        if (!estConnecte() || !$reservation_id) {
            rediriger('/plateforme_location/public/?page=reservations');
        }

        $reservation = $reservation_model->obtenirParId($reservation_id);
        if (!$reservation || $reservation['proprietaire_id'] !== $_SESSION['utilisateur_id']) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=reservations');
        }

        if ($reservation_model->confirmer($reservation_id)) {
            afficherMessage('Réservation confirmée', 'success');
        } else {
            afficherMessage('Erreur lors de la confirmation', 'error');
        }
        rediriger('/plateforme_location/public/?page=reservations');
        break;

    case 'annuler':
        if (!estConnecte() || !$reservation_id) {
            rediriger('/plateforme_location/public/?page=reservations');
        }

        $reservation = $reservation_model->obtenirParId($reservation_id);
        if (!$reservation || ($reservation['locataire_id'] !== $_SESSION['utilisateur_id'] && $reservation['proprietaire_id'] !== $_SESSION['utilisateur_id'])) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=reservations');
        }

        if ($reservation_model->annuler($reservation_id)) {
            afficherMessage('Réservation annulée', 'success');
        } else {
            afficherMessage('Erreur lors de l\'annulation', 'error');
        }
        rediriger('/plateforme_location/public/?page=reservations');
        break;
}
