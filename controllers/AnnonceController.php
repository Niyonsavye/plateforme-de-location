<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Annonce.php';
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Avis.php';
require_once __DIR__ . '/../includes/session.php';

$annonce_model = new Annonce($pdo);
$categorie_model = new Categorie($pdo);
$avis_model = new Avis($pdo);

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$annonce_id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($action) {
    case 'liste':
        $categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : null;
        $annonces = $annonce_model->obtenirTous($categorie_id);
        $categories = $categorie_model->obtenirTous();
        break;

    case 'detail':
        if (!$annonce_id) {
            rediriger('/plateforme_location/public/?page=annonces');
        }
        $annonce = $annonce_model->obtenirParId($annonce_id);
        if (!$annonce) {
            afficherMessage('Annonce non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=annonces');
        }
        $avis_list = $avis_model->obtenirParAnnonce($annonce_id);
        $note_moyenne = $avis_model->obtenirNoteMoyenne($annonce_id);
        break;

    case 'mes_annonces':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        if ($_SESSION['role'] !== 'proprietaire') {
            afficherMessage('Accès réservé aux propriétaires', 'error');
            rediriger('/plateforme_location/public/');
        }
        $annonces = $annonce_model->obtenirParProprietaire($_SESSION['utilisateur_id']);
        break;

    case 'creer':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        if ($_SESSION['role'] !== 'proprietaire') {
            afficherMessage('Accès réservé aux propriétaires', 'error');
            rediriger('/plateforme_location/public/');
        }

        $categories = $categorie_model->obtenirTous();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = htmlspecialchars($_POST['titre'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            $prix_par_jour = floatval($_POST['prix_par_jour'] ?? 0);
            $adresse = htmlspecialchars($_POST['adresse'] ?? '');
            $categorie_id = intval($_POST['categorie_id'] ?? 0);

            if (empty($titre) || empty($description) || empty($adresse) || $prix_par_jour <= 0 || $categorie_id <= 0) {
                afficherMessage('Tous les champs sont obligatoires', 'error');
            } else {
                $resultat = $annonce_model->creer($titre, $description, $prix_par_jour, $adresse, $categorie_id, $_SESSION['utilisateur_id']);
                if ($resultat['success']) {
                    afficherMessage('Annonce créée avec succès !', 'success');
                    rediriger('/plateforme_location/public/?page=annonces&action=mes_annonces');
                } else {
                    afficherMessage('Erreur lors de la création', 'error');
                }
            }
        }
        break;

    case 'editer':
        if (!estConnecte() || !$annonce_id) {
            rediriger('/plateforme_location/public/?page=annonces');
        }

        $annonce = $annonce_model->obtenirParId($annonce_id);
        if (!$annonce || $annonce['proprietaire_id'] !== $_SESSION['utilisateur_id']) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=annonces&action=mes_annonces');
        }

        $categories = $categorie_model->obtenirTous();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = htmlspecialchars($_POST['titre'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            $prix_par_jour = floatval($_POST['prix_par_jour'] ?? 0);
            $adresse = htmlspecialchars($_POST['adresse'] ?? '');
            $categorie_id = intval($_POST['categorie_id'] ?? 0);
            $disponible = isset($_POST['disponible']) ? 1 : 0;

            if (empty($titre) || empty($description) || empty($adresse) || $prix_par_jour <= 0) {
                afficherMessage('Tous les champs sont obligatoires', 'error');
            } else {
                if ($annonce_model->mettreAJour($annonce_id, $titre, $description, $prix_par_jour, $adresse, $categorie_id, $disponible)) {
                    afficherMessage('Annonce mise à jour', 'success');
                    rediriger('/plateforme_location/public/?page=annonces&action=mes_annonces');
                } else {
                    afficherMessage('Erreur lors de la mise à jour', 'error');
                }
            }
        }
        break;

    case 'supprimer':
        if (!estConnecte() || !$annonce_id) {
            rediriger('/plateforme_location/public/?page=annonces');
        }

        $annonce = $annonce_model->obtenirParId($annonce_id);
        if (!$annonce || $annonce['proprietaire_id'] !== $_SESSION['utilisateur_id']) {
            afficherMessage('Accès refusé', 'error');
            rediriger('/plateforme_location/public/?page=annonces&action=mes_annonces');
        }

        if ($annonce_model->supprimer($annonce_id)) {
            afficherMessage('Annonce supprimée', 'success');
            rediriger('/plateforme_location/public/?page=annonces&action=mes_annonces');
        } else {
            afficherMessage('Erreur lors de la suppression', 'error');
        }
        break;

    case 'recherche':
        $terme = htmlspecialchars($_GET['terme'] ?? '');
        if (!empty($terme)) {
            $annonces = $annonce_model->chercher($terme);
        } else {
            $annonces = [];
        }
        break;
}
