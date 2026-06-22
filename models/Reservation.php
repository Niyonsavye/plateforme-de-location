<?php

class Reservation {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Créer une réservation
    public function creer($annonce_id, $locataire_id, $date_debut, $date_fin, $prix_total) {
        // Vérifier que la période est disponible
        if (!$this->periodeDisponible($annonce_id, $date_debut, $date_fin)) {
            return ['success' => false, 'message' => 'Cette période n\'est pas disponible'];
        }

        $query = $this->pdo->prepare('
            INSERT INTO reservations (annonce_id, locataire_id, date_debut, date_fin, prix_total)
            VALUES (?, ?, ?, ?, ?)
        ');

        if ($query->execute([$annonce_id, $locataire_id, $date_debut, $date_fin, $prix_total])) {
            return ['success' => true, 'id' => $this->pdo->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }

    // Vérifier si une période est disponible
    public function periodeDisponible($annonce_id, $date_debut, $date_fin) {
        $query = $this->pdo->prepare('
            SELECT COUNT(*) as total FROM reservations
            WHERE annonce_id = ? 
            AND statut != "annule"
            AND ((date_debut <= ? AND date_fin >= ?) 
                OR (date_debut <= ? AND date_fin >= ?)
                OR (date_debut >= ? AND date_fin <= ?))
        ');
        
        $query->execute([
            $annonce_id,
            $date_fin, $date_debut,
            $date_fin, $date_debut,
            $date_debut, $date_fin
        ]);
        
        $result = $query->fetch();
        return $result['total'] == 0;
    }

    // Obtenir une réservation par ID
    public function obtenirParId($id) {
        $query = $this->pdo->prepare('
            SELECT r.*, a.titre, a.prix_par_jour, u.nom, u.prenom
            FROM reservations r
            JOIN annonces a ON r.annonce_id = a.id
            JOIN utilisateurs u ON r.locataire_id = u.id
            WHERE r.id = ?
        ');
        $query->execute([$id]);
        return $query->fetch();
    }

    // Obtenir les réservations d'un locataire
    public function obtenirParLocataire($locataire_id) {
        $query = $this->pdo->prepare('
            SELECT r.*, a.titre, a.adresse, a.prix_par_jour
            FROM reservations r
            JOIN annonces a ON r.annonce_id = a.id
            WHERE r.locataire_id = ?
            ORDER BY r.date_creation DESC
        ');
        $query->execute([$locataire_id]);
        return $query->fetchAll();
    }

    // Obtenir les réservations d'une annonce
    public function obtenirParAnnonce($annonce_id) {
        $query = $this->pdo->prepare('
            SELECT r.*, u.nom, u.prenom, u.email
            FROM reservations r
            JOIN utilisateurs u ON r.locataire_id = u.id
            WHERE r.annonce_id = ?
            ORDER BY r.date_debut ASC
        ');
        $query->execute([$annonce_id]);
        return $query->fetchAll();
    }

    // Mettre à jour le statut
    public function mettreAJourStatut($id, $statut) {
        $query = $this->pdo->prepare('UPDATE reservations SET statut = ? WHERE id = ?');
        return $query->execute([$statut, $id]);
    }

    // Annuler une réservation
    public function annuler($id) {
        return $this->mettreAJourStatut($id, 'annule');
    }

    // Confirmer une réservation
    public function confirmer($id) {
        return $this->mettreAJourStatut($id, 'confirme');
    }

    // Obtenir les réservations en attente
    public function obtenirEnAttente() {
        $query = $this->pdo->query('
            SELECT r.*, a.titre, u.nom, u.prenom
            FROM reservations r
            JOIN annonces a ON r.annonce_id = a.id
            JOIN utilisateurs u ON r.locataire_id = u.id
            WHERE r.statut = "en_attente"
            ORDER BY r.date_creation DESC
        ');
        return $query->fetchAll();
    }
}
