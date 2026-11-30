CREATE DATABASE IF NOT EXISTS todo_list CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;g
USE todo_list;
DROP TABLE IF EXISTS tache;
DROP TABLE IF EXISTS liste;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    mdp_hash VARCHAR(255) NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE liste (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nom VARCHAR(255) NOT NULL,
    utilisateur_id INT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tache (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    liste_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    priorite ENUM('basse', 'normale', 'haute') NOT NULL DEFAULT 'normale',
    statut ENUM('a_faire', 'en_cours', 'terminee') NOT NULL DEFAULT 'a_faire',
    echeance DATE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (liste_id) REFERENCES liste(id) ON DELETE CASCADE
) ENGINE=InnoDB;