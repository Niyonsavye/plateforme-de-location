# Plateforme de Location PHP

Une plateforme complète et fonctionnelle de location de biens immobiliers développée en **PHP pur** avec architecture **MVC**.

## 🎯 Fonctionnalités Principales

### ✅ Authentification & Gestion des utilisateurs
- Inscription avec choix de rôle (Locataire/Propriétaire)
- Connexion sécurisée avec BCRYPT
- Gestion du profil utilisateur
- Changement de mot de passe

### ✅ Gestion des Annonces (Propriétaires)
- ✏️ Créer, modifier, supprimer des annonces
- 📸 Support des photos (structure prête)
- 🏷️ Catégorisation des annonces
- 📊 Vue des avis et notes moyennes
- 💰 Gestion des prix

### ✅ Réservations (Locataires)
- 📅 Réserver une annonce avec dates
- ⚠️ Vérification de disponibilité automatique
- 📋 Historique des réservations
- 🔄 Gestion du statut (en attente, confirmée, annulée, terminée)

### ✅ Système d'Avis
- ⭐ Notes de 1 à 5 étoiles
- 💬 Commentaires détaillés
- 📊 Affichage des avis par annonce
- 🗑️ Suppression d'avis

### ✅ Fonction Administrateur
- 🏷️ Gestion des catégories
- 👥 Gestion future des utilisateurs
- 📈 Statistiques (prête pour extension)

## 🏗️ Architecture du Projet

```
plateforme_location/
│
├── 📂 config/
│   ├── database.php          # Configuration PDO MySQL
│   └── config.php            # Constantes et paramètres globaux
│
├── 📂 models/                # Modèles (Accès à la BD)
│   ├── Utilisateur.php       # Gestion des comptes
│   ├── Annonce.php           # Gestion des annonces
│   ├── Reservation.php       # Gestion des réservations
│   ├── Avis.php              # Gestion des avis
│   └── Categorie.php         # Gestion des catégories
│
├── 📂 controllers/           # Contrôleurs
│   ├── AuthController.php    # Authentification
│   ├── AnnonceController.php # Annonces
│   ├── ReservationController.php # Réservations
│   ├── AvisController.php    # Avis
│   └── AdminController.php   # Administration
│
├── 📂 views/                 # Templates HTML
│   ├── accueil.php           # Page d'accueil
│   ├── auth/                 # Pages d'authentification
│   │   ├── inscription.php
│   │   └── connexion.php
│   ├── annonces/             # Pages des annonces
│   │   ├── liste.php
│   │   ├── detail.php
│   │   ├── creer.php
│   │   ├── editer.php
│   │   └── mes-annonces.php
│   ├── reservations/         # Pages des réservations
│   │   ├── liste.php
│   │   └── detail.php
│   ├── avis/                 # Pages des avis
│   │   └── ajouter.php
│   ├── profil/               # Page de profil
│   │   └── index.php
│   ├── admin/                # Pages d'administration
│   │   └── categories/
│   │       ├── liste.php
│   │       ├── creer.php
│   │       └── editer.php
│   └── layouts/              # Layouts
│       └── auth.php
│
├── 📂 includes/
│   └── session.php           # Gestion des sessions et helpers
│
├── 📂 public/                # Dossier web root
│   ├── index.php             # Point d'entrée principal
│   ├── .htaccess             # URL rewriting
│   ├── 📂 css/
│   │   └── style.css         # Styles Bootstrap personnalisés
│   ├── 📂 js/
│   │   └── main.js           # JavaScript (validation, utils)
│   └── 📂 images/
│       └── uploads/          # Dossier pour uploads (futur)
│
├── 📂 (root)
│   ├── database.sql          # Script SQL de création
│   ├── README.md             # Documentation complète
│   ├── DEMARRAGE_RAPIDE.md   # Guide de démarrage
│   ├── ARCHITECTURE.md       # Ce fichier
│   └── .gitignore            # Fichiers à ignorer

```

## 🔄 Flux de Données

### Authentification
```
Utilisateur → Formulaire → POST index.php (?page=auth&action=connexion)
    ↓
AuthController → Validations → PDO Query → Utilisateur.php
    ↓
Session créée → Redirection vers accueil
```

### Création d'Annonce
```
Propriétaire → Formulaire → POST index.php (?page=annonces&action=creer)
    ↓
AnnonceController → Validations → Annonce.php
    ↓
Insert dans BD → Redirection vers mes annonces
```

### Réservation
```
Locataire → Sélectionner dates → POST index.php (?page=reservations&action=creer)
    ↓
ReservationController → Vérifier disponibilité → Reservation.php
    ↓
Insert dans BD → Email notification (futur) → Vue liste réservations
```

## 🔐 Sécurité

✅ **Authentification**
- Mots de passe hashés avec BCRYPT
- Sessions sécurisées côté serveur
- Protection CSRF (prête pour extension)

✅ **Données**
- Requêtes SQL préparées (PDO)
- Échappement des données avec htmlspecialchars()
- Validation des entrées utilisateur

✅ **Accès**
- Vérification des rôles utilisateur
- Contrôle d'accès par page
- Restriction des modifications non autorisées

## 📊 Base de Données

### Tables principales
- `utilisateurs` - Comptes utilisateurs
- `categories` - Catégories d'annonces
- `annonces` - Annonces publiées
- `reservations` - Réservations effectuées
- `avis` - Avis et commentaires
- `photos_annonces` - Support photos (optionnel)

### Clés étrangères
- Intégrité référentielle avec CASCADE et SET NULL
- Index sur colonnes fréquemment recherchées

## 🛠️ Technologies Utilisées

| Technologie | Version | Utilisation |
|-------------|---------|------------|
| PHP | 7.4+ | Backend |
| MySQL | 5.7+ | Base de données |
| Bootstrap | 5.1.3 | Framework CSS |
| PDO | Native | Accès BD |
| JavaScript | ES6 | Validation, animations |

## 🚀 Déploiement

### Prérequis Serveur
- PHP 7.4+ avec extensions PDO_MySQL
- MySQL 5.7+ ou MariaDB 10.3+
- Apache/Nginx avec mod_rewrite
- SSL/TLS recommandé

### Étapes de déploiement
1. Uploader les fichiers via FTP/SFTP
2. Créer la base de données MySQL
3. Importer `database.sql`
4. Configurer `config/database.php`
5. Vérifier les permissions des dossiers
6. Accéder via le domaine configuré

## 🎓 Points d'Extension

La plateforme est prête pour :
- ✉️ **Emails** : Notifications de réservation
- 🖼️ **Upload d'images** : System photos complet
- 💳 **Paiements** : Intégration Stripe/PayPal
- 📱 **API REST** : Pour mobile app
- 🔍 **Recherche avancée** : Elasticsearch
- 📊 **Analytics** : Dashboard admin
- 🌍 **Multi-langue** : Support i18n

## 📝 Conventions de Code

### Nommage
- Fichiers : CamelCase.php (Utilisateur.php)
- Variables : camelCase ($utilisateur, $prix_total)
- Constantes : SCREAMING_SNAKE_CASE (DB_NAME)
- Fonctions : camelCase (obtenirParId())

### Structure
- 1 modèle par table
- 1 contrôleur par domaine
- Vues en HTML simple + Bootstrap
- Pas de logique métier dans les vues

### Commentaires
```php
// Commentaires court pour logique simple
/**
 * Fonction complète
 * @param type $variable Description
 * @return type Description
 */
```

## 🐛 Débogage

### Mode Debug
Activer dans `config/config.php`:
```php
define('APP_DEBUG', true);
```

### Logs
Ajouter dans une classe :
```php
error_log("Message de debug", 0);
```

## 📈 Performance

### Optimisations implémentées
- Index sur colonnes JOIN
- Prepared statements (sécurité + cache)
- Sessions en fichier système
- CSS/JS minifiés et CDN Bootstrap

### À améliorer
- Pagination (actuallement tout en mémoire)
- Cache des catégories
- Lazy loading des images
- Database query optimization

## 👥 Rôles et Permissions

| Action | Locataire | Propriétaire | Admin |
|--------|-----------|-------------|-------|
| Voir annonces | ✅ | ✅ | ✅ |
| Créer annonce | ❌ | ✅ | ✅ |
| Modifier annonce | ❌ | ✅(propre) | ✅ |
| Réserver | ✅ | ❌ | ✅ |
| Laisser avis | ✅ | ✅ | ✅ |
| Gérer catégories | ❌ | ❌ | ✅ |

## 📞 Support & Questions

Pour plus d'informations :
- Voir `README.md` pour l'installation
- Voir `DEMARRAGE_RAPIDE.md` pour le guide d'usage
- Consulter les fichiers de code commentés

---

**Développement:** PHP MVC classique  
**Version:** 1.0  
**Licence:** Libre d'utilisation  
**Dernière mise à jour:** 2024
