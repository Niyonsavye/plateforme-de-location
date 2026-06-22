<?php

class Annonce {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Créer une nouvelle annonce
    public function creer($titre, $description, $prix_par_jour, $adresse, $categorie_id, $proprietaire_id) {
        $query = $this->pdo->prepare('
            INSERT INTO annonces (titre, description, prix_par_jour, adresse, categorie_id, proprietaire_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        
        if ($query->execute([$titre, $description, $prix_par_jour, $adresse, $categorie_id, $proprietaire_id])) {
            return ['success' => true, 'id' => $this->pdo->lastInsertId()];
        }
        return ['success' => false];
    }

    // Obtenir une annonce par ID
    public function obtenirParId($id) {
        $query = $this->pdo->prepare('
            SELECT a.*, c.nom as categorie_nom, u.nom, u.prenom 
            FROM annonces a
            LEFT JOIN categories c ON a.categorie_id = c.id
            LEFT JOIN utilisateurs u ON a.proprietaire_id = u.id
            WHERE a.id = ?
        ');
        $query->execute([$id]);
        return $query->fetch();
    }

    // Obtenir toutes les annonces
    public function obtenirTous($categorie_id = null, $disponible_seulement = true) {
        $sql = '
            SELECT a.*, c.nom as categorie_nom, u.nom, u.prenom 
            FROM annonces a
            LEFT JOIN categories c ON a.categorie_id = c.id
            LEFT JOIN utilisateurs u ON a.proprietaire_id = u.id
            WHERE 1=1
        ';

        $params = [];
        
        if ($categorie_id) {
            $sql .= ' AND a.categorie_id = ?';
            $params[] = $categorie_id;
        }
        
        if ($disponible_seulement) {
            $sql .= ' AND a.disponible = 1';
        }

        $sql .= ' ORDER BY a.date_creation DESC';
        
        $query = $this->pdo->prepare($sql);
        $query->execute($params);
        return $query->fetchAll();
    }

    // Obtenir les annonces d'un propriétaire
    public function obtenirParProprietaire($proprietaire_id) {
        $query = $this->pdo->prepare('
            SELECT a.*, c.nom as categorie_nom
            FROM annonces a
            LEFT JOIN categories c ON a.categorie_id = c.id
            WHERE a.proprietaire_id = ?
            ORDER BY a.date_creation DESC
        ');
        $query->execute([$proprietaire_id]);
        return $query->fetchAll();
    }

    // Mettre à jour une annonce
    public function mettreAJour($id, $titre, $description, $prix_par_jour, $adresse, $categorie_id, $disponible) {
        $query = $this->pdo->prepare('
            UPDATE annonces 
            SET titre = ?, description = ?, prix_par_jour = ?, adresse = ?, categorie_id = ?, disponible = ?
            WHERE id = ?
        ');
        return $query->execute([$titre, $description, $prix_par_jour, $adresse, $categorie_id, $disponible, $id]);
    }

    // Supprimer une annonce
    public function supprimer($id) {
        $query = $this->pdo->prepare('DELETE FROM annonces WHERE id = ?');
        return $query->execute([$id]);
    }

    // Obtenir la note moyenne d'une annonce
    public function obtenirNoteMoyenne($annonce_id) {
        $query = $this->pdo->prepare('SELECT AVG(note) as moyenne FROM avis WHERE annonce_id = ?');
        $query->execute([$annonce_id]);
        $result = $query->fetch();
        return $result['moyenne'] ? round($result['moyenne'], 1) : 0;
    }

    // Compter les avis
    public function compterAvis($annonce_id) {
        $query = $this->pdo->prepare('SELECT COUNT(*) as total FROM avis WHERE annonce_id = ?');
        $query->execute([$annonce_id]);
        $result = $query->fetch();
        return $result['total'];
    }

    // Chercher des annonces
    public function chercher($terme) {
        $terme = '%' . $terme . '%';
        $query = $this->pdo->prepare('
            SELECT a.*, c.nom as categorie_nom, u.nom, u.prenom 
            FROM annonces a
            LEFT JOIN categories c ON a.categorie_id = c.id
            LEFT JOIN utilisateurs u ON a.proprietaire_id = u.id
            WHERE (a.titre LIKE ? OR a.description LIKE ? OR a.adresse LIKE ?)
            AND a.disponible = 1
            ORDER BY a.date_creation DESC
        ');
        $query->execute([$terme, $terme, $terme]);
        return $query->fetchAll();
    }
}
