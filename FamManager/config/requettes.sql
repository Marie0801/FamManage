
-- ------------------------------
-- DATABASE 1: sevice1Utilisateur
-- ------------------------------
CREATE DATABASE IF NOT EXISTS sevice1Utilisateur;
USE sevice1Utilisateur;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR*(100) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'utilisateur') DEFAULT 'utilisateur',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    dernier_login DATETIME
);

-- ------------------------------
-- DATABASE 2: service2Besoin
-- ------------------------------
CREATE DATABASE IF NOT EXISTS service2Besoin;
USE service2Besoin;

CREATE TABLE IF NOT EXISTS besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    priorite ENUM('haute', 'moyenne', 'basse') DEFAULT 'moyenne',
    cout_estime DECIMAL(10,2),
    statut ENUM('en_attente', 'repondu') DEFAULT 'en_attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_reponse DATETIME,
    FOREIGN KEY (utilisateur_id) REFERENCES user_service_db.utilisateurs(id)
);

-- ------------------------------
-- DATABASE 3: service3finance
-- ------------------------------
CREATE DATABASE IF NOT EXISTS service3finance;
USE service3finance;

CREATE TABLE IF NOT EXISTS revenus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    source VARCHAR(100),
    montant DECIMAL(10,2),
    date DATE,
    FOREIGN KEY (admin_id) REFERENCES user_service_db.utilisateurs(id)
);

CREATE TABLE IF NOT EXISTS depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    description TEXT,
    montant DECIMAL(10,2),
    date DATE,
    FOREIGN KEY (admin_id) REFERENCES user_service_db.utilisateurs(id)
);

CREATE TABLE IF NOT EXISTS dettes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    creancier VARCHAR(100),
    montant DECIMAL(10,2),
    description TEXT,
    statut ENUM('en_cours', 'payee') DEFAULT 'en_cours',
    date DATE,
    FOREIGN KEY (admin_id) REFERENCES user_service_db.utilisateurs(id)
);

-- ------------------------------
-- DATABASE 4: service4localisation
-- ------------------------------
CREATE DATABASE IF NOT EXISTS service4localisation;
USE service4localisation;

CREATE TABLE IF NOT EXISTS localisations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    latitude DECIMAL(9,6),
    longitude DECIMAL(9,6),
    adresse VARCHAR(255),
    date_heure DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES user_service_db.utilisateurs(id)
);

