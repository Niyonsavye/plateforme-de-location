<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../includes/session.php';

$categorie_model = new Categorie($pdo);

// Vérifier que l'utilisateur est admin
if (!estConnecte() || $_SESSION['role'] !== 'admin') {
    afficherMessage('Accès administrateur réservé', 'error');
    rediriger('/plateforme_location/public/');
}

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$categorie_id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($action) {
    case 'liste':
        $categories = $categorie_model->obtenirTous();
        $vue = 'admin/categories/liste';
        break;

    case 'creer':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['nom'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');

            if (empty($nom)) {
                afficherMessage('Le nom est obligatoire', 'error');
            } else {
                $resultat = $categorie_model->creer($nom, $description);
                if ($resultat['success']) {
                    afficherMessage('Catégorie créée', 'success');
                    rediriger('/plateforme_location/public/?page=admin&action=categories');
                } else {
                    afficherMessage('Erreur lors de la création', 'error');
                }
            }
        }
        $vue = 'admin/categories/creer';
        break;

    case 'editer':
        if (!$categorie_id) {
            rediriger('/plateforme_location/public/?page=admin&action=categories');
        }

        $categorie = $categorie_model->obtenirParId($categorie_id);
        if (!$categorie) {
            afficherMessage('Catégorie non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=admin&action=categories');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['nom'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');

            if (empty($nom)) {
                afficherMessage('Le nom est obligatoire', 'error');
            } else {
                if ($categorie_model->mettreAJour($categorie_id, $nom, $description)) {
                    afficherMessage('Catégorie mise à jour', 'success');
                    rediriger('/plateforme_location/public/?page=admin&action=categories');
                } else {
                    afficherMessage('Erreur lors de la mise à jour', 'error');
                }
            }
        }
        $vue = 'admin/categories/editer';
        break;

    case 'supprimer':
        if (!$categorie_id) {
            rediriger('/plateforme_location/public/?page=admin&action=categories');
        }

        $categorie = $categorie_model->obtenirParId($categorie_id);
        if (!$categorie) {
            afficherMessage('Catégorie non trouvée', 'error');
            rediriger('/plateforme_location/public/?page=admin&action=categories');
        }

        if ($categorie_model->supprimer($categorie_id)) {
            afficherMessage('Catégorie supprimée', 'success');
        } else {
            afficherMessage('Erreur lors de la suppression', 'error');
        }
        rediriger('/plateforme_location/public/?page=admin&action=categories');
        break;

    default:
        $categories = $categorie_model->obtenirTous();
        $vue = 'admin/categories/liste';
        break;
}
