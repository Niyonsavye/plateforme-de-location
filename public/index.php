<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

// Inclure les contrôleurs
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AnnonceController.php';
require_once __DIR__ . '/../controllers/ReservationController.php';
require_once __DIR__ . '/../controllers/AvisController.php';

// Récupérer la page demandée
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

// Déterminer quelle vue afficher
$vue = '';
$donnees = [];

switch ($page) {
    case 'auth':
        // Incluire le contrôleur d'authentification
        include __DIR__ . '/../controllers/AuthController.php';
        // La vue sera définie par le contrôleur
        $vue = 'layouts/auth';
        break;

    case 'annonces':
        // Inclure le contrôleur d'annonces
        include __DIR__ . '/../controllers/AnnonceController.php';
        // La vue va être déterminée par l'action
        if (isset($action)) {
            switch ($action) {
                case 'detail':
                    $vue = 'annonces/detail';
                    break;
                case 'mes_annonces':
                    $vue = 'annonces/mes-annonces';
                    break;
                case 'creer':
                    $vue = 'annonces/creer';
                    break;
                case 'editer':
                    $vue = 'annonces/editer';
                    break;
                case 'recherche':
                    $vue = 'annonces/liste';
                    break;
                default:
                    $vue = 'annonces/liste';
            }
        } else {
            $vue = 'annonces/liste';
        }
        break;

    case 'reservations':
        // Inclure le contrôleur de réservations
        include __DIR__ . '/../controllers/ReservationController.php';
        if (isset($action) && $action === 'detail') {
            $vue = 'reservations/detail';
        } else {
            $vue = 'reservations/liste';
        }
        break;

    case 'avis':
        // Inclure le contrôleur d'avis
        include __DIR__ . '/../controllers/AvisController.php';
        if (isset($action) && $action === 'ajouter') {
            $vue = 'avis/ajouter';
        }
        break;

    case 'profil':
        if (!estConnecte()) {
            rediriger('?page=auth&action=connexion');
        }
        require_once __DIR__ . '/../models/Utilisateur.php';
        $utilisateur_model = new Utilisateur($pdo);
        $utilisateur = $utilisateur_model->obtenirParId($_SESSION['utilisateur_id']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_profil'])) {
            if ($_POST['action_profil'] === 'update') {
                $nom = htmlspecialchars($_POST['nom'] ?? '');
                $prenom = htmlspecialchars($_POST['prenom'] ?? '');
                $email = htmlspecialchars($_POST['email'] ?? '');

                if ($utilisateur_model->mettreAJourProfil($_SESSION['utilisateur_id'], $nom, $prenom, $email)) {
                    $_SESSION['nom'] = $nom;
                    $_SESSION['prenom'] = $prenom;
                    $_SESSION['email'] = $email;
                    afficherMessage('Profil mis à jour', 'success');
                } else {
                    afficherMessage('Erreur lors de la mise à jour', 'error');
                }
            } elseif ($_POST['action_profil'] === 'mdp') {
                $ancien_mdp = $_POST['ancien_mdp'] ?? '';
                $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
                $confirmation = $_POST['confirmation'] ?? '';

                if ($nouveau_mdp !== $confirmation) {
                    afficherMessage('Les mots de passe ne correspondent pas', 'error');
                } elseif (strlen($nouveau_mdp) < 6) {
                    afficherMessage('Le mot de passe doit contenir au moins 6 caractères', 'error');
                } elseif ($utilisateur_model->changerMotDePasse($_SESSION['utilisateur_id'], $ancien_mdp, $nouveau_mdp)) {
                    afficherMessage('Mot de passe changé avec succès', 'success');
                } else {
                    afficherMessage('Ancien mot de passe incorrect', 'error');
                }
            }
        }
        $vue = 'profil/index';
        break;

    case 'admin':
        if (!estConnecte() || $_SESSION['role'] !== 'admin') {
            afficherMessage('Accès réservé aux administrateurs', 'error');
            rediriger('?page=accueil');
        }
        // Inclure le contrôleur d'administration
        include __DIR__ . '/../controllers/AdminController.php';
        // La vue sera définie par le contrôleur admin
        break;

    default:
        $vue = 'accueil';
        break;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de Location</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/plateforme_location/public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/plateforme_location/public/">🏠 Plateforme de Location</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/plateforme_location/public/?page=annonces">Annonces</a>
                    </li>
                    <?php if (estConnecte()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/plateforme_location/public/?page=reservations">Réservations</a>
                        </li>
                        <?php if ($_SESSION['role'] === 'proprietaire'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/plateforme_location/public/?page=annonces&action=mes_annonces">Mes Annonces</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/plateforme_location/public/?page=annonces&action=creer">Créer Annonce</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <?php echo $_SESSION['prenom']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="/plateforme_location/public/?page=profil">Mon Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/plateforme_location/public/?page=auth&action=deconnexion">Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/plateforme_location/public/?page=auth&action=connexion">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/plateforme_location/public/?page=auth&action=inscription">Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Messages -->
    <div class="container mt-3">
        <?php $message = obtenirMessage();
        if ($message): ?>
            <div class="alert alert-<?php echo $message['type'] === 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                <?php echo $message['contenu']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Contenu -->
    <main class="container my-4">
        <?php include __DIR__ . '/../views/' . $vue . '.php'; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <div class="container">
            <p>&copy; 2024 Plateforme de Location. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/plateforme_location/public/js/main.js"></script>
</body>
</html>
