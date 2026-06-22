<?php
/**
 * Fichier de configuration global
 * Constantes et paramètres généraux de l'application
 */

// Paramètres généraux
define('APP_NAME', 'Plateforme de Location');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/plateforme_location/');
define('APP_DEBUG', false); // Mettre à true pour déboguer

// Configuration des sessions
define('SESSION_LIFETIME', 3600); // 1 heure
define('REMEMBER_ME_LIFETIME', 604800); // 7 jours

// Configuration des uploads
define('MAX_FILE_SIZE', 5242880); // 5MB en bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('UPLOAD_DIR', __DIR__ . '/../public/images/uploads/');

// Pagination
define('ITEMS_PER_PAGE', 12);

// Dates et zones horaires
define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i');
date_default_timezone_set('Europe/Paris');

// Erreur reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}
