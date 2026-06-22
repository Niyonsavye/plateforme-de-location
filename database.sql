-- ========================================
-- BASE DE DONNÉES - PLATEFORME DE LOCATION
-- ========================================

CREATE DATABASE IF NOT EXISTS plateforme_location;
USE plateforme_location;

-- 1. Table Utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('locataire', 'proprietaire', 'admin') DEFAULT 'locataire',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Table Catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Table Annonces
CREATE TABLE annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    prix_par_jour DECIMAL(10,2) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    disponible TINYINT(1) DEFAULT 1,
    categorie_id INT,
    proprietaire_id INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (proprietaire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Table Galerie Photos
CREATE TABLE photos_annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    annonce_id INT,
    chemin_configuration VARCHAR(255) NOT NULL,
    est_principale TINYINT(1) DEFAULT 0,
    FOREIGN KEY (annonce_id) REFERENCES annonces(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Table Réservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    annonce_id INT,
    locataire_id INT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'confirme', 'annule', 'termine') DEFAULT 'en_attente',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (annonce_id) REFERENCES annonces(id) ON DELETE CASCADE,
    FOREIGN KEY (locataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Table Avis / Commentaires
CREATE TABLE avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    annonce_id INT,
    locataire_id INT,
    note INT CHECK (note >= 1 AND note <= 5),
    commentaire TEXT,
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (annonce_id) REFERENCES annonces(id) ON DELETE CASCADE,
    FOREIGN KEY (locataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- INSERTION DE CATÉGORIES PAR DÉFAUT
-- ========================================

INSERT INTO categories (nom, description) VALUES
('Appartement', 'Appartements modernes et confortables'),
('Maison', 'Maisons spacieuses avec jardin'),
('Studio', 'Studios petits et fonctionnels'),
('Villa', 'Villas de luxe avec piscine'),
('Loft', 'Lofts contemporains avec vue'),
('Chalet', 'Chalets de montagne ou à la campagne');

-- ========================================
-- CRÉER DES INDICES POUR AMÉLIORER LES PERFORMANCES
-- ========================================

CREATE INDEX idx_annonces_proprietaire ON annonces(proprietaire_id);
CREATE INDEX idx_annonces_categorie ON annonces(categorie_id);
CREATE INDEX idx_reservations_locataire ON reservations(locataire_id);
CREATE INDEX idx_reservations_annonce ON reservations(annonce_id);
CREATE INDEX idx_avis_annonce ON avis(annonce_id);
CREATE INDEX idx_avis_locataire ON avis(locataire_id);
