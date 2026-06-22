<?php
// Vérifier quelle action d'authentification est demandée
$action = isset($_GET['action']) ? $_GET['action'] : 'connexion';

switch ($action) {
    case 'inscription':
        include __DIR__ . '/../auth/inscription.php';
        break;
    case 'connexion':
        include __DIR__ . '/../auth/connexion.php';
        break;
    default:
        include __DIR__ . '/../auth/connexion.php';
}
?>
