<?php

class Utilisateur {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Inscription d'un nouvel utilisateur
    public function inscrire($nom, $prenom, $email, $mot_de_passe, $role = 'locataire') {
        // Vérifier si l'email existe déjà
        $query = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $query->execute([$email]);
        if ($query->fetch()) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
        }

        // Insérer le nouvel utilisateur
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);
        $query = $this->pdo->prepare('INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)');
        
        if ($query->execute([$nom, $prenom, $email, $mot_de_passe_hash, $role])) {
            return ['success' => true, 'message' => 'Inscription réussie', 'id' => $this->pdo->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
    }

    // Connexion
    public function connecter($email, $mot_de_passe) {
        $query = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $query->execute([$email]);
        $utilisateur = $query->fetch();

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            return ['success' => true, 'utilisateur' => $utilisateur];
        }
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
    }

    // Obtenir un utilisateur par ID
    public function obtenirParId($id) {
        $query = $this->pdo->prepare('SELECT id, nom, prenom, email, role, date_inscription FROM utilisateurs WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    // Mettre à jour le profil
    public function mettreAJourProfil($id, $nom, $prenom, $email) {
        $query = $this->pdo->prepare('UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ?');
        return $query->execute([$nom, $prenom, $email, $id]);
    }

    // Changer le mot de passe
    public function changerMotDePasse($id, $ancien_mdp, $nouveau_mdp) {
        $utilisateur = $this->obtenirParId($id);
        if (!$utilisateur || !password_verify($ancien_mdp, $utilisateur['mot_de_passe'])) {
            return false;
        }
        
        $nouveau_mdp_hash = password_hash($nouveau_mdp, PASSWORD_BCRYPT);
        $query = $this->pdo->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?');
        return $query->execute([$nouveau_mdp_hash, $id]);
    }

    // Obtenir tous les propriétaires
    public function obtenirProprietaires() {
        $query = $this->pdo->query('SELECT id, nom, prenom, email FROM utilisateurs WHERE role = "proprietaire"');
        return $query->fetchAll();
    }
}
