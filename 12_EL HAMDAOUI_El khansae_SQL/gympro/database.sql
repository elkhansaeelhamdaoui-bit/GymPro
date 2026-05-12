CREATE DATABASE IF NOT EXISTS gympro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gympro;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS inscriptions_cours;
DROP TABLE IF EXISTS seances;
DROP TABLE IF EXISTS cours;
DROP TABLE IF EXISTS abonnements;
DROP TABLE IF EXISTS membres;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    telephone VARCHAR(30),
    date_naissance DATE,
    sexe ENUM('Homme','Femme','Autre') NOT NULL DEFAULT 'Homme',
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE abonnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    type ENUM('Mensuel','Trimestriel','Annuel') NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_abonnements_membre FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    description TEXT,
    coach VARCHAR(120) NOT NULL,
    capacite_max INT NOT NULL DEFAULT 20,
    couleur CHAR(7) NOT NULL DEFAULT '#00e676',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cours_id INT NOT NULL,
    jour ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi') NOT NULL,
    heure_debut TIME NOT NULL,
    duree INT NOT NULL DEFAULT 60,
    salle ENUM('Salle A','Salle B','Salle C','Studio') NOT NULL DEFAULT 'Salle A',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_seances_cours FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inscriptions_cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    seance_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_membre_seance (membre_id, seance_id),
    CONSTRAINT fk_inscriptions_membre FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE,
    CONSTRAINT fk_inscriptions_seance FOREIGN KEY (seance_id) REFERENCES seances(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO membres (nom, prenom, email, telephone, date_naissance, sexe, date_inscription) VALUES
('El Hamdaoui', 'Yassine', 'yassine@gympro.ma', '0600000001', '1998-04-18', 'Homme', CURRENT_DATE),
('Benali', 'Sara', 'sara@gympro.ma', '0600000002', '2001-09-11', 'Femme', CURRENT_DATE),
('Ait Omar', 'Nadia', 'nadia@gympro.ma', '0600000003', '1995-02-24', 'Femme', CURRENT_DATE);

INSERT INTO abonnements (membre_id, type, date_debut, date_fin, prix) VALUES
(1, 'Mensuel', CURRENT_DATE, DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY), 35.00),
(2, 'Trimestriel', DATE_SUB(CURRENT_DATE, INTERVAL 10 DAY), DATE_ADD(CURRENT_DATE, INTERVAL 80 DAY), 90.00),
(3, 'Mensuel', DATE_SUB(CURRENT_DATE, INTERVAL 40 DAY), DATE_SUB(CURRENT_DATE, INTERVAL 10 DAY), 35.00);

INSERT INTO cours (nom, description, coach, capacite_max, couleur) VALUES
('Cross Training', 'Renforcement complet et cardio intensif.', 'Coach Karim', 18, '#00e676'),
('Yoga Flow', 'Mobilite, respiration et souplesse.', 'Coach Lina', 16, '#3498db'),
('Boxing Fit', 'Conditionnement physique inspire boxe.', 'Coach Amine', 14, '#ff4757'),
('Pilates', 'Gainage et posture.', 'Coach Sofia', 12, '#a855f7');

INSERT INTO seances (cours_id, jour, heure_debut, duree, salle) VALUES
(1, 'Lundi', '08:00:00', 60, 'Salle A'),
(2, 'Mardi', '10:00:00', 60, 'Studio'),
(3, 'Mercredi', '18:00:00', 75, 'Salle B'),
(4, 'Jeudi', '17:00:00', 60, 'Studio'),
(1, 'Samedi', '11:00:00', 60, 'Salle A');

INSERT INTO inscriptions_cours (membre_id, seance_id) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 3);

