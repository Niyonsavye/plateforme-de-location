<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../includes/session.php';

$utilisateur_model = new Utilisateur($pdo);
$action = isset($_GET['action']) ? $_GET['action'] : 'accueil';

switch ($action) {
    case 'inscription':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = htmlspecialchars($_POST['nom'] ?? '');
            $prenom = htmlspecialchars($_POST['prenom'] ?? '');
            $email = htmlspecialchars($_POST['email'] ?? '');
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';
            $mot_de_passe_confirmation = $_POST['mot_de_passe_confirmation'] ?? '';
            $role = htmlspecialchars($_POST['role'] ?? 'locataire');

            // Validation
            if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
                afficherMessage('Tous les champs sont obligatoires', 'error');
            } elseif ($mot_de_passe !== $mot_de_passe_confirmation) {
                afficherMessage('Les mots de passe ne correspondent pas', 'error');
            } elseif (strlen($mot_de_passe) < 6) {
                afficherMessage('Le mot de passe doit contenir au moins 6 caractères', 'error');
            } else {
                $resultat = $utilisateur_model->inscrire($nom, $prenom, $email, $mot_de_passe, $role);
                if ($resultat['success']) {
                    afficherMessage('Inscription réussie ! Vous pouvez maintenant vous connecter.', 'success');
                    rediriger('/plateforme_location/public/?page=auth&action=connexion');
                } else {
                    afficherMessage($resultat['message'], 'error');
                }
            }
        }
        break;

    case 'connexion':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = htmlspecialchars($_POST['email'] ?? '');
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';

            if (empty($email) || empty($mot_de_passe)) {
                afficherMessage('Email et mot de passe obligatoires', 'error');
            } else {
                $resultat = $utilisateur_model->connecter($email, $mot_de_passe);
                if ($resultat['success']) {
                    $_SESSION['utilisateur_id'] = $resultat['utilisateur']['id'];
                    $_SESSION['nom'] = $resultat['utilisateur']['nom'];
                    $_SESSION['prenom'] = $resultat['utilisateur']['prenom'];
                    $_SESSION['email'] = $resultat['utilisateur']['email'];
                    $_SESSION['role'] = $resultat['utilisateur']['role'];
                    
                    afficherMessage('Bienvenue ' . $resultat['utilisateur']['prenom'] . ' !', 'success');
                    rediriger('/plateforme_location/public/');
                } else {
                    afficherMessage($resultat['message'], 'error');
                }
            }
        }
        break;

    case 'deconnexion':
        deconnecter();
        break;

    case 'profil':
        if (!estConnecte()) {
            rediriger('/plateforme_location/public/?page=auth&action=connexion');
        }
        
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
        break;
}
            return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères'];
        }

        return $this->utilisateur->inscrire($nom, $prenom, $email, $mot_de_passe, $role);
    }

    // Afficher le formulaire de connexion
    public function afficherConnexion() {
        return 'auth/connexion';
    }

    // Traiter la connexion
    public function traiterConnexion($email, $mot_de_passe) {
        if (empty($email) || empty($mot_de_passe)) {
            return ['success' => false, 'message' => 'Email et mot de passe obligatoires'];
        }

        $resultat = $this->utilisateur->connecter($email, $mot_de_passe);
        
        if ($resultat['success']) {
            $_SESSION['utilisateur_id'] = $resultat['utilisateur']['id'];
            $_SESSION['nom'] = $resultat['utilisateur']['nom'];
            $_SESSION['prenom'] = $resultat['utilisateur']['prenom'];
            $_SESSION['email'] = $resultat['utilisateur']['email'];
            $_SESSION['role'] = $resultat['utilisateur']['role'];
        }

        return $resultat;
    }

    // Profil utilisateur
    public function afficherProfil($utilisateur_id) {
        $utilisateur = $this->utilisateur->obtenirParId($utilisateur_id);
        return ['vue' => 'profil/index', 'donnees' => ['utilisateur' => $utilisateur]];
    }

    // Mettre à jour le profil
    public function mettreAJourProfil($utilisateur_id, $nom, $prenom, $email) {
        if (empty($nom) || empty($prenom) || empty($email)) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires'];
        }

        if ($this->utilisateur->mettreAJourProfil($utilisateur_id, $nom, $prenom, $email)) {
            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['email'] = $email;
            return ['success' => true, 'message' => 'Profil mis à jour avec succès'];
        }

        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }

    // Changer le mot de passe
    public function changerMotDePasse($utilisateur_id, $ancien_mdp, $nouveau_mdp, $confirmer_mdp) {
        if (empty($ancien_mdp) || empty($nouveau_mdp) || empty($confirmer_mdp)) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires'];
        }

        if ($nouveau_mdp !== $confirmer_mdp) {
            return ['success' => false, 'message' => 'Les mots de passe ne correspondent pas'];
        }

        if (strlen($nouveau_mdp) < 6) {
            return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères'];
        }

        if ($this->utilisateur->changerMotDePasse($utilisateur_id, $ancien_mdp, $nouveau_mdp)) {
            return ['success' => true, 'message' => 'Mot de passe changé avec succès'];
        }

        return ['success' => false, 'message' => 'Ancien mot de passe incorrect'];
    }
}
