<?php
/**
 * Fichier README.md
 * Instructions pour installer et utiliser la plateforme
 */
?>
# 🏠 Plateforme de Location

Une plateforme complète de location de biens immobiliers en PHP.

## 📋 Fonctionnalités

✅ **Authentification**
- Inscription avec choix du rôle (Locataire/Propriétaire)
- Connexion sécurisée (mot de passe hashé)
- Gestion du profil utilisateur
- Changement de mot de passe

✅ **Gestion des Annonces**
- Créer, modifier, supprimer des annonces (Propriétaires)
- Consulter les annonces disponibles (tous)
- Recherche et filtrage par catégorie
- Affichage du détail avec avis

✅ **Réservations**
- Créer une réservation (Locataires)
- Vérifier la disponibilité des périodes
- Accepter/refuser les réservations (Propriétaires)
- Historique des réservations

✅ **Avis et Commentaires**
- Laisser des avis avec note (1-5 étoiles)
- Consulter les avis des annonces
- Supprimer ses propres avis

## 🛠️ Installation

### Prérequis
- PHP 7.4+ avec PDO MySQL
- MySQL/MariaDB
- Apache ou autre serveur web

### Étapes d'installation

1. **Créer la base de données**
   ```sql
   Copiez et exécutez le contenu du fichier `database.sql` dans phpMyAdmin ou MySQL CLI
   ```

2. **Configurer la connexion**
   - Ouvrez `config/database.php`
   - Modifiez les identifiants de connexion si nécessaire :
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'plateforme_location');
     ```

3. **Accéder à l'application**
   ```
   http://localhost/plateforme_location/public/
   ```

## 📁 Structure du projet

```
plateforme_location/
├── config/
│   └── database.php          # Configuration BD
├── models/
│   ├── Utilisateur.php
│   ├── Annonce.php
│   ├── Reservation.php
│   ├── Avis.php
│   └── Categorie.php
├── controllers/
│   ├── AuthController.php
│   ├── AnnonceController.php
│   ├── ReservationController.php
│   └── AvisController.php
├── views/
│   ├── accueil.php
│   ├── auth/
│   ├── annonces/
│   ├── reservations/
│   ├── avis/
│   ├── profil/
│   └── layouts/
├── includes/
│   └── session.php           # Gestion des sessions
└── public/
    ├── index.php             # Point d'entrée
    ├── css/
    │   └── style.css
    └── js/
        └── main.js
```

## 👥 Rôles utilisateurs

### Locataire
- Parcourir les annonces
- Rechercher et filtrer
- Créer des réservations
- Laisser des avis
- Gérer son profil

### Propriétaire
- Créer/modifier/supprimer des annonces
- Gérer les réservations reçues
- Voir les avis sur les annonces
- Gérer son profil

## 🔒 Sécurité

- ✅ Mots de passe hashés avec BCRYPT
- ✅ Protection contre les injections SQL (requêtes préparées)
- ✅ Validation et échappement des données
- ✅ Sessions sécurisées
- ✅ Vérification des droits d'accès

## 🎨 Technologies utilisées

- **Backend:** PHP 7.4+
- **Base de données:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript
- **Pattern:** MVC (Model-View-Controller)

## 📝 Notes d'utilisation

### Créer une annonce
1. Se connecter en tant que Propriétaire
2. Cliquer sur "Créer Annonce"
3. Remplir tous les champs requis
4. Sélectionner une catégorie
5. Valider

### Faire une réservation
1. Se connecter en tant que Locataire
2. Consulter les annonces
3. Cliquer "Voir détails"
4. Cliquer "Réserver maintenant"
5. Sélectionner les dates

### Laisser un avis
1. Avoir une réservation confirmée
2. Aller au détail de l'annonce
3. Cliquer "Ajouter un avis"
4. Sélectionner la note et commentaire
5. Soumettre

## 🐛 Dépannage

**Erreur de connexion BD:**
- Vérifier les identifiants dans `config/database.php`
- Vérifier que MySQL est démarré
- Vérifier que la base de données existe

**Pas de sessions:**
- Vérifier que les sessions PHP sont activées
- Vérifier les permissions sur le dossier tmp

**Pages blanche:**
- Vérifier les logs PHP
- Activer le mode debug si nécessaire

## 📧 Support

Pour toute question ou problème, veuillez vérifier:
- Que PHP est correctement installé
- Que la base de données est créée
- Que les permissions des fichiers sont correctes

## 📄 Licence

Projet d'apprentissage - Libre d'utilisation

---

**Version:** 1.0  
**Dernière mise à jour:** 2024
