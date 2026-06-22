<?php
/**
 * Script de vérification d'installation
 * Accédez à: http://localhost/plateforme_location/public/check.php
 */

$erreurs = [];
$avertissements = [];
$succes = [];

// ===================================
// Vérifications de l'environnement
// ===================================

// Vérifier PHP
$version_php = phpversion();
if (version_compare($version_php, '7.4', '>=')) {
    $succes[] = "✅ PHP $version_php (7.4+ requis)";
} else {
    $erreurs[] = "❌ PHP version: $version_php (7.4+ requis)";
}

// Vérifier les extensions PHP
$extensions = ['PDO', 'pdo_mysql', 'openssl', 'mbstring'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        $succes[] = "✅ Extension PHP: $ext";
    } else {
        $erreurs[] = "❌ Extension PHP manquante: $ext";
    }
}

// ===================================
// Vérification des fichiers
// ===================================

$fichiers_requis = [
    '../config/database.php',
    '../config/config.php',
    '../includes/session.php',
    '../models/Utilisateur.php',
    '../models/Annonce.php',
    '../models/Reservation.php',
    '../models/Avis.php',
    '../models/Categorie.php',
    '../controllers/AuthController.php',
    '../controllers/AnnonceController.php',
    '../controllers/ReservationController.php',
    '../controllers/AvisController.php',
    '../controllers/AdminController.php',
    'index.php',
    'css/style.css',
    'js/main.js'
];

foreach ($fichiers_requis as $fichier) {
    if (file_exists($fichier)) {
        $succes[] = "✅ Fichier: $fichier";
    } else {
        $erreurs[] = "❌ Fichier manquant: $fichier";
    }
}

// ===================================
// Vérification de la base de données
// ===================================

try {
    require_once '../config/database.php';
    $succes[] = "✅ Connexion à la base de données réussie";
    
    // Vérifier les tables
    $tables = ['utilisateurs', 'categories', 'annonces', 'reservations', 'avis'];
    
    foreach ($tables as $table) {
        $query = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($query->fetch()) {
            $succes[] = "✅ Table présente: $table";
        } else {
            $erreurs[] = "❌ Table manquante: $table";
        }
    }
    
} catch (PDOException $e) {
    $erreurs[] = "❌ Connexion BD échouée: " . $e->getMessage();
}

// ===================================
// Vérification des permissions
// ===================================

if (is_writable('../')) {
    $succes[] = "✅ Dossier root accessible en écriture";
} else {
    $avertissements[] = "⚠️ Dossier root non accessible en écriture";
}

if (is_writable('./images/')) {
    $succes[] = "✅ Dossier public/images/ accessible en écriture";
} else {
    $avertissements[] = "⚠️ Dossier images/ non accessible en écriture";
}

// ===================================
// Affichage HTML
// ===================================

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification d'Installation - Plateforme de Location</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .check-item { margin: 10px 0; font-family: monospace; }
        .check-success { color: #28a745; }
        .check-error { color: #dc3545; }
        .check-warning { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">🔍 Vérification d'Installation</h1>
        <p class="text-muted">Plateforme de Location v1.0</p>
        <hr>

        <!-- Résultats -->
        <div class="row">
            <div class="col-md-8">
                
                <!-- Erreurs -->
                <?php if (count($erreurs) > 0): ?>
                <div class="alert alert-danger">
                    <h5>❌ Erreurs Détectées ({{ count($erreurs) }})</h5>
                    <?php foreach ($erreurs as $erreur): ?>
                        <div class="check-item check-error"><?php echo htmlspecialchars($erreur); ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Avertissements -->
                <?php if (count($avertissements) > 0): ?>
                <div class="alert alert-warning">
                    <h5>⚠️ Avertissements ({{ count($avertissements) }})</h5>
                    <?php foreach ($avertissements as $avert): ?>
                        <div class="check-item check-warning"><?php echo htmlspecialchars($avert); ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Succès -->
                <?php if (count($succes) > 0): ?>
                <div class="alert alert-success">
                    <h5>✅ Vérifications Réussies ({{ count($succes) }})</h5>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <?php foreach ($succes as $item): ?>
                            <div class="check-item check-success"><?php echo htmlspecialchars($item); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Résumé -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Résumé</h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Erreurs:</strong> 
                            <span class="badge bg-<?php echo count($erreurs) > 0 ? 'danger' : 'success'; ?>">
                                <?php echo count($erreurs); ?>
                            </span>
                        </p>
                        <p>
                            <strong>Avertissements:</strong>
                            <span class="badge bg-<?php echo count($avertissements) > 0 ? 'warning' : 'success'; ?>">
                                <?php echo count($avertissements); ?>
                            </span>
                        </p>
                        <p>
                            <strong>Vérifications OK:</strong>
                            <span class="badge bg-success">
                                <?php echo count($succes); ?>
                            </span>
                        </p>

                        <hr>

                        <?php if (count($erreurs) === 0 && count($avertissements) === 0): ?>
                            <div class="alert alert-success">
                                ✅ <strong>Tout est OK!</strong>
                                <a href="index.php" class="btn btn-primary btn-sm mt-2">Accéder à l'application</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                ❌ <strong>Des corrections sont nécessaires</strong>
                                <p class="mt-2 mb-0">Veuillez corriger les erreurs ci-contre.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informations Serveur</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>PHP Version:</strong><br><?php echo phpversion(); ?></p>
                        <p><strong>Serveur:</strong><br><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?></p>
                        <p><strong>Répertoire:</strong><br><?php echo __DIR__; ?></p>
                        <p><strong>OS:</strong><br><?php echo PHP_OS; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="mt-5">

        <!-- Actions -->
        <div class="mt-4">
            <h3>Étapes suivantes</h3>
            <ol>
                <li>Corriger les erreurs détectées</li>
                <li>Vérifier la configuration de <code>config/database.php</code></li>
                <li>Créer la base de données avec <code>database.sql</code></li>
                <li>(Optionnel) Importer des données d'exemple depuis <code>data_exemple.sql</code></li>
                <li>Accéder à l'application via <code>index.php</code></li>
            </ol>

            <p class="mt-3">
                <a href="index.php" class="btn btn-primary">📱 Retour à l'Application</a>
                <a href="../README.md" class="btn btn-secondary">📖 Lire la Documentation</a>
            </p>
        </div>

        <hr class="mt-5">
        <footer class="text-muted text-center">
            <p>Plateforme de Location v1.0 - Script de vérification</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
