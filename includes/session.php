<?php
// Gestion des sessions

session_start();

// Fonction pour vérifier si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

// Fonction pour vérifier le rôle de l'utilisateur
function verifierRole($role_requis) {
    if (!estConnecte()) {
        return false;
    }
    return $_SESSION['role'] === $role_requis;
}

// Fonction pour récupérer l'utilisateur connecté
function obtenirUtilisateurConnecte() {
    if (estConnecte()) {
        return [
            'id' => $_SESSION['utilisateur_id'],
            'nom' => $_SESSION['nom'],
            'prenom' => $_SESSION['prenom'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

// Fonction pour déconnecter
function deconnecter() {
    session_destroy();
    header('Location: /plateforme_location/public/index.php');
    exit();
}

// Fonction de redirection
function rediriger($url) {
    header('Location: ' . $url);
    exit();
}

// Fonction de message d'alerte
function afficherMessage($message, $type = 'info') {
    $_SESSION['message'] = [
        'contenu' => $message,
        'type' => $type
    ];
}

// Fonction pour récupérer et supprimer le message
function obtenirMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return null;
}
