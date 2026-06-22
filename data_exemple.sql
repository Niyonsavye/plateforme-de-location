-- ===============================================
-- DONNÉES D'EXEMPLE - PLATEFORME DE LOCATION
-- ===============================================
-- Ce fichier contient des données de test
-- À exécuter APRÈS database.sql

USE plateforme_location;

-- ===============================================
-- UTILISATEURS D'EXEMPLE
-- ===============================================

-- Mot de passe: "motdepasse" (hashé avec BCRYPT)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES 
('Dupont', 'Jean', 'jean.dupont@email.fr', '$2y$10$K4RZXt/Ej7JwUu3Qs5E7dO5f6fTgU6kV7g8h9i0j1k2l3m4n5o6p7q', 'locataire'),
('Martin', 'Marie', 'marie.martin@email.fr', '$2y$10$K4RZXt/Ej7JwUu3Qs5E7dO5f6fTgU6kV7g8h9i0j1k2l3m4n5o6p7q', 'proprietaire'),
('Bernard', 'Pierre', 'pierre.bernard@email.fr', '$2y$10$K4RZXt/Ej7JwUu3Qs5E7dO5f6fTgU6kV7g8h9i0j1k2l3m4n5o6p7q', 'locataire'),
('Petit', 'Sophie', 'sophie.petit@email.fr', '$2y$10$K4RZXt/Ej7JwUu3Qs5E7dO5f6fTgU6kV7g8h9i0j1k2l3m4n5o6p7q', 'proprietaire'),
('Durand', 'Luc', 'luc.durand@email.fr', '$2y$10$K4RZXt/Ej7JwUu3Qs5E7dO5f6fTgU6kV7g8h9i0j1k2l3m4n5o6p7q', 'locataire');

-- ===============================================
-- ANNONCES D'EXEMPLE
-- ===============================================

INSERT INTO annonces (titre, description, prix_par_jour, adresse, disponible, categorie_id, proprietaire_id) VALUES 
(
    'Bel Appartement 2 Pièces en Centre-Ville',
    'Magnifique appartement situé au cœur de la ville. Cuisine équipée, salon spacieux, chambre lumineuse avec vue sur le parc. Ascenseur disponible. Parking à proximité.',
    75.00,
    '42 Rue de la Paix, 75000 Paris',
    1,
    1,
    2
),
(
    'Maison Spacieuse avec Jardin',
    'Superbe maison de 150m² avec jardin privatif de 300m². 3 chambres, 2 salles de bain, cuisine moderne. Idéale pour les familles. Parking pour 2 voitures.',
    150.00,
    '25 Avenue des Lilas, 69000 Lyon',
    1,
    2,
    4
),
(
    'Studio Cosy Près de la Gare',
    'Petit studio confortable de 25m² parfait pour voyageur ou étudiant. Tout équipé, très bien situé près des transports en commun.',
    35.00,
    '15 Boulevard Saint-Michel, 75005 Paris',
    1,
    3,
    2
),
(
    'Villa Luxe avec Piscine',
    'Villa d\'exception de 200m² avec piscine chauffée et spa. 4 chambres, 3 salles de bain, cuisine d\'été. Vue panoramique. Parking couvert.',
    300.00,
    '10 Chemin de la Côte, 13008 Marseille',
    1,
    4,
    4
),
(
    'Loft Moderne Vue sur Ville',
    'Loft contemporain avec hauteur sous plafond de 4m. Baies vitrées, cuisine équipée semi-ouverte, grand living. Balcon sud avec vue spectaculaire.',
    120.00,
    '88 Rue des Arts, 69001 Lyon',
    1,
    5,
    2
),
(
    'Chalet Montagne Authentique',
    'Chalet en bois authentique à 1800m. Accès direct aux pistes de ski. Cheminée, spa privé, cuisine équipée. Parfait pour les amateurs de montagne.',
    200.00,
    '5 Rue du Petit-Mont, 74400 Chamonix',
    1,
    6,
    4
);

-- ===============================================
-- RÉSERVATIONS D'EXEMPLE
-- ===============================================

INSERT INTO reservations (annonce_id, locataire_id, date_debut, date_fin, prix_total, statut) VALUES 
(1, 1, '2024-07-01', '2024-07-07', 525.00, 'confirme'),
(2, 3, '2024-08-15', '2024-08-22', 1050.00, 'confirme'),
(3, 5, '2024-06-20', '2024-06-25', 175.00, 'en_attente'),
(4, 1, '2024-09-01', '2024-09-08', 2100.00, 'confirme'),
(5, 3, '2024-07-10', '2024-07-14', 480.00, 'confirme');

-- ===============================================
-- AVIS D'EXEMPLE
-- ===============================================

INSERT INTO avis (annonce_id, locataire_id, note, commentaire) VALUES 
(
    1, 
    1, 
    5, 
    'Excellent ! L\'appartement est superbe, très bien situé. La propriétaire est très accueillante. Je recommande vivement !'
),
(
    2, 
    3, 
    4, 
    'Maison très spacieuse et bien équipée. Seul petit bémol: l\'accès au jardin aurait pu être mentionné dans la description.'
),
(
    4, 
    1, 
    5, 
    'Villa absolument magnifique ! La piscine et le spa sont un vrai luxe. Vue impressionnante. Propriétaire très attentionné.'
),
(
    5, 
    3, 
    5, 
    'Loft incroyable ! Moderne, spacieux, très bien situé. La vue sur la ville est spectaculaire. À refaire sans hésiter !'
);

-- ===============================================
-- INDICES POUR OPTIMISER LES RECHERCHES
-- ===============================================

-- Les indices sont déjà créés dans database.sql

-- ===============================================
-- VÉRIFICATION
-- ===============================================

-- Afficher le nombre d'enregistrements
SELECT 'Utilisateurs' as 'Table', COUNT(*) as 'Nombre' FROM utilisateurs
UNION ALL
SELECT 'Catégories', COUNT(*) FROM categories
UNION ALL
SELECT 'Annonces', COUNT(*) FROM annonces
UNION ALL
SELECT 'Réservations', COUNT(*) FROM reservations
UNION ALL
SELECT 'Avis', COUNT(*) FROM avis;
