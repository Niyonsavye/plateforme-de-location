<?php

class Categorie {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtenir toutes les catégories
    public function obtenirTous() {
        $query = $this->pdo->query('SELECT * FROM categories ORDER BY nom ASC');
        return $query->fetchAll();
    }

    // Obtenir une catégorie par ID
    public function obtenirParId($id) {
        $query = $this->pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    // Créer une catégorie
    public function creer($nom, $description = null) {
        $query = $this->pdo->prepare('
            INSERT INTO categories (nom, description)
            VALUES (?, ?)
        ');
        
        if ($query->execute([$nom, $description])) {
            return ['success' => true, 'id' => $this->pdo->lastInsertId()];
        }
        return ['success' => false];
    }

    // Mettre à jour une catégorie
    public function mettreAJour($id, $nom, $description = null) {
        $query = $this->pdo->prepare('
            UPDATE categories
            SET nom = ?, description = ?
            WHERE id = ?
        ');
        return $query->execute([$nom, $description, $id]);
    }

    // Supprimer une catégorie
    public function supprimer($id) {
        $query = $this->pdo->prepare('DELETE FROM categories WHERE id = ?');
        return $query->execute([$id]);
    }

    // Compter les annonces par catégorie
    public function compterAnnonces($categorie_id) {
        $query = $this->pdo->prepare('
            SELECT COUNT(*) as total FROM annonces
            WHERE categorie_id = ? AND disponible = 1
        ');
        $query->execute([$categorie_id]);
        $result = $query->fetch();
        return $result['total'];
    }
}
