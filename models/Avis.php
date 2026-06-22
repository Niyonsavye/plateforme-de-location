<?php

class Avis {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Ajouter un avis
    public function ajouter($annonce_id, $locataire_id, $note, $commentaire) {
        // Vérifier que l'utilisateur a loué cette annonce
        $query = $this->pdo->prepare('
            SELECT COUNT(*) as total FROM reservations
            WHERE annonce_id = ? AND locataire_id = ? AND statut = "confirme"
        ');
        $query->execute([$annonce_id, $locataire_id]);
        $result = $query->fetch();

        if ($result['total'] == 0) {
            return ['success' => false, 'message' => 'Vous devez avoir loué cette annonce pour laisser un avis'];
        }

        // Vérifier qu'un avis n'existe pas déjà
        $query = $this->pdo->prepare('
            SELECT id FROM avis WHERE annonce_id = ? AND locataire_id = ?
        ');
        $query->execute([$annonce_id, $locataire_id]);
        if ($query->fetch()) {
            return ['success' => false, 'message' => 'Vous avez déjà donné votre avis sur cette annonce'];
        }

        // Ajouter l'avis
        $query = $this->pdo->prepare('
            INSERT INTO avis (annonce_id, locataire_id, note, commentaire)
            VALUES (?, ?, ?, ?)
        ');

        if ($query->execute([$annonce_id, $locataire_id, $note, $commentaire])) {
            return ['success' => true, 'id' => $this->pdo->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'avis'];
    }

    // Obtenir les avis d'une annonce
    public function obtenirParAnnonce($annonce_id) {
        $query = $this->pdo->prepare('
            SELECT a.*, u.nom, u.prenom
            FROM avis a
            JOIN utilisateurs u ON a.locataire_id = u.id
            WHERE a.annonce_id = ?
            ORDER BY a.date_publication DESC
        ');
        $query->execute([$annonce_id]);
        return $query->fetchAll();
    }

    // Obtenir un avis par ID
    public function obtenirParId($id) {
        $query = $this->pdo->prepare('
            SELECT a.*, u.nom, u.prenom, ann.titre
            FROM avis a
            JOIN utilisateurs u ON a.locataire_id = u.id
            JOIN annonces ann ON a.annonce_id = ann.id
            WHERE a.id = ?
        ');
        $query->execute([$id]);
        return $query->fetch();
    }

    // Supprimer un avis
    public function supprimer($id) {
        $query = $this->pdo->prepare('DELETE FROM avis WHERE id = ?');
        return $query->execute([$id]);
    }

    // Obtenir la note moyenne
    public function obtenirNoteMoyenne($annonce_id) {
        $query = $this->pdo->prepare('
            SELECT AVG(note) as moyenne, COUNT(*) as total
            FROM avis
            WHERE annonce_id = ?
        ');
        $query->execute([$annonce_id]);
        return $query->fetch();
    }
}
