<!-- GUIDE DE DÉMARRAGE RAPIDE -->

# 🚀 Guide de Démarrage Rapide

## Étape 1 : Installer la base de données

1. Ouvrez **phpMyAdmin** ou connectez-vous à MySQL
2. Allez dans l'onglet **"SQL"** ou **"Requête"**
3. Copiez le contenu du fichier `database.sql`
4. Collez-le et exécutez (bouton "Exécuter")

Ou via la ligne de commande :
```bash
mysql -u root < database.sql
```

## Étape 2 : Vérifier la configuration

Ouvrez le fichier `config/database.php` et vérifiez :
```php
define('DB_HOST', 'localhost');     // Votre hôte
define('DB_USER', 'root');          // Votre utilisateur
define('DB_PASS', '');              // Votre mot de passe
define('DB_NAME', 'plateforme_location');
```

## Étape 3 : Accéder à l'application

Ouvrez votre navigateur et allez à :
```
http://localhost/plateforme_location/public/
```

## 🔑 Comptes de test

### Compte Locataire
```
Email: locataire@test.fr
Mot de passe: motdepasse
```

### Compte Propriétaire
```
Email: proprio@test.fr
Mot de passe: motdepasse
```

**Remarque:** Ces comptes peuvent être créés lors de l'inscription

## 📚 Tutoriel d'utilisation

### 1️⃣ S'inscrire
- Cliquez sur **"Inscription"** en haut à droite
- Choisissez votre rôle (Locataire ou Propriétaire)
- Remplissez le formulaire et cliquez **"S'inscrire"**

### 2️⃣ Se connecter
- Cliquez sur **"Connexion"**
- Entrez votre email et mot de passe
- Cliquez **"Se connecter"**

### 3️⃣ Créer une annonce (pour Propriétaire)
- Connectez-vous en tant que propriétaire
- Cliquez **"Créer Annonce"** dans la barre de navigation
- Remplissez les détails :
  - Titre de l'annonce
  - Description complète
  - Adresse
  - Prix par jour
  - Sélectionnez une catégorie
- Cliquez **"Créer l'annonce"**

### 4️⃣ Parcourir les annonces
- Cliquez **"Annonces"** dans la navigation
- Explorez les annonces disponibles
- Utilisez les filtres par catégorie
- Ou recherchez avec le champ de recherche

### 5️⃣ Réserver une annonce (pour Locataire)
- Connectez-vous en tant que locataire
- Allez à **"Annonces"**
- Cliquez sur une annonce
- Cliquez **"Réserver maintenant"**
- Sélectionnez vos dates
- Validez la réservation

### 6️⃣ Laisser un avis
- Une fois que vous avez loué (réservation confirmée)
- Allez au détail de l'annonce
- Cliquez **"Ajouter un avis"**
- Donnez une note (1-5 étoiles)
- Écrivez votre commentaire
- Validez

### 7️⃣ Gérer son profil
- Cliquez sur votre nom en haut à droite
- Sélectionnez **"Mon Profil"**
- Mettez à jour vos infos ou changez votre mot de passe

## ⚙️ Configuration avancée

### Modifier les paramètres
Éditez `config/config.php` pour :
- Activer/désactiver le mode debug
- Changer la durée des sessions
- Configurer les uploads d'images
- Changer le nombre d'éléments par page

### Ajouter une catégorie
Vous pouvez ajouter des catégories directement via SQL :
```sql
INSERT INTO categories (nom, description) VALUES 
('Ma Catégorie', 'Description');
```

Les catégories par défaut incluent :
- Appartement
- Maison
- Studio
- Villa
- Loft
- Chalet

## 🔒 Sécurité

L'application utilise :
- ✅ BCRYPT pour le hashage des mots de passe
- ✅ Requêtes préparées pour éviter les injections SQL
- ✅ Validation et échappement de toutes les données
- ✅ Gestion sécurisée des sessions

## 🐛 En cas de problème

### Erreur "Erreur de connexion à la base de données"
1. Vérifiez que MySQL est démarré
2. Vérifiez les identifiants dans `config/database.php`
3. Vérifiez que la base de données `plateforme_location` existe

### Les images ne s'affichent pas
1. Vérifiez que le dossier `public/images/` existe
2. Vérifiez les permissions du dossier

### Sessions ne se maintiennent pas
1. Vérifiez que les cookies sont activés dans votre navigateur
2. Vérifiez que le dossier `/tmp` est accessible

### Page blanche
1. Activez le mode debug dans `config/config.php`
2. Vérifiez les logs PHP (généralement dans `/var/log/php-fpm/error.log`)

## 📞 Support

Pour toute question, consultez le fichier `README.md` ou vérifiez :
- Que PHP 7.4+ est installé : `php -v`
- Que l'extension PDO MySQL est activée
- Que MySQL est en cours d'exécution

## ✅ Checklist de démarrage

- [ ] Base de données créée
- [ ] Fichiers `config/database.php` configurés
- [ ] Fichier `public/index.php` accessible via HTTP
- [ ] Un compte utilisateur créé
- [ ] Première annonce créée (si propriétaire)

**Vous êtes prêt!** 🎉

---

**Version:** 1.0  
**Dernière mise à jour:** 2024
