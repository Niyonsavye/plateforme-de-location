<?php

require_once '../config/database.php';
require_once '../models/Annonce.php';
require_once '../models/Categorie.php';
require_once '../models/Avis.php';

class AnnoncesController {
    private $annonce;
    private $categorie;
    private $avis;

    public function __construct($pdo) {
        $this->annonce = new Annonce($pdo);
        $this->categorie = new Categorie($pdo);
        $this->avis = new Avis($pdo);
    }

    // Lister toutes les annonces
    public function listerTous($categorie_id = null) {
        $annonces = $this->annonce->obtenirTous($categorie_id, true);
        
        // Ajouter les infos d'avis pour chaque annonce
        foreach ($annonces as &$ann) {
            $note = $this->annonce->obtenirNoteMoyenne($ann['id']);
            $ann['note_moyenne'] = $note;
            $ann['nombre_avis'] = $this->annonce->compterAvis($ann['id']);
        }

        $categories = $this->categorie->obtenirTous();

        return [
            'vue' => 'annonces/liste',
            'donnees' => [
                'annonces' => $annonces,
                'categories' => $categories,
                'categorie_selectionnee' => $categorie_id
            ]
        ];
    }

    // Afficher détails d'une annonce
    public function afficherDetail($id) {
        $annonce = $this->annonce->obtenirParId($id);
        
        if (!$annonce) {
            return ['erreur' => 'Annonce non trouvée'];
        }

        $avis = $this->avis->obtenirParAnnonce($id);
        $stats_avis = $this->avis->obtenirNoteMoyenne($id);

        return [
            'vue' => 'annonces/detail',
            'donnees' => [
                'annonce' => $annonce,
                'avis' => $avis,
                'stats_avis' => $stats_avis
            ]
        ];
    }

    // Afficher formulaire création annonce
    public function afficherCreation() {
        $categories = $this->categorie->obtenirTous();
        return [
            'vue' => 'annonces/creation',
            'donnees' => ['categories' => $categories]
        ];
    }

    // Traiter la création d'une annonce
    public function creerAnnonce($titre, $description, $prix_par_jour, $adresse, $categorie_id, $proprietaire_id) {
        // Validation
        if (empty($titre) || empty($description) || empty($adresse)) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires'];
        }

        if ($prix_par_jour <= 0) {
            return ['success' => false, 'message' => 'Le prix doit être supérieur à 0'];
        }

        return $this->annonce->creer($titre, $description, $prix_par_jour, $adresse, $categorie_id, $proprietaire_id);
    }

    // Afficher les annonces du propriétaire
    public function mesAnnonces($proprietaire_id) {
        $annonces = $this->annonce->obtenirParProprietaire($proprietaire_id);
        
        foreach ($annonces as &$ann) {
            $ann['note_moyenne'] = $this->annonce->obtenirNoteMoyenne($ann['id']);
            $ann['nombre_avis'] = $this->annonce->compterAvis($ann['id']);
        }

        return [
            'vue' => 'annonces/mes-annonces',
            'donnees' => ['annonces' => $annonces]
        ];
    }

    // Afficher formulaire modification
    public function afficherModification($id) {
        $annonce = $this->annonce->obtenirParId($id);
        $categories = $this->categorie->obtenirTous();

        return [
            'vue' => 'annonces/modification',
            'donnees' => [
                'annonce' => $annonce,
                'categories' => $categories
            ]
        ];
    }

    // Mettre à jour une annonce
    public function mettreAJourAnnonce($id, $titre, $description, $prix_par_jour, $adresse, $categorie_id, $disponible) {
        if (empty($titre) || empty($description) || empty($adresse)) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires'];
        }

        if ($prix_par_jour <= 0) {
            return ['success' => false, 'message' => 'Le prix doit être supérieur à 0'];
        }

        if ($this->annonce->mettreAJour($id, $titre, $description, $prix_par_jour, $adresse, $categorie_id, $disponible)) {
            return ['success' => true, 'message' => 'Annonce mise à jour avec succès'];
        }

        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }

    // Supprimer une annonce
    public function supprimerAnnonce($id) {
        if ($this->annonce->supprimer($id)) {
            return ['success' => true, 'message' => 'Annonce supprimée avec succès'];
        }
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }

    // Chercher des annonces
    public function chercher($terme) {
        $annonces = $this->annonce->chercher($terme);
        
        foreach ($annonces as &$ann) {
            $ann['note_moyenne'] = $this->annonce->obtenirNoteMoyenne($ann['id']);
            $ann['nombre_avis'] = $this->annonce->compterAvis($ann['id']);
        }

        $categories = $this->categorie->obtenirTous();

        return [
            'vue' => 'annonces/liste',
            'donnees' => [
                'annonces' => $annonces,
                'categories' => $categories,
                'terme_recherche' => $terme
            ]
        ];
    }
}
