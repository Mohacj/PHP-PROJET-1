CREATE DATABASE IF NOT EXISTS todo_list CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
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



-- =====================================================
-- Données de test
-- Comptes : alice / Alice2026!   bob / Bob2026!
-- =====================================================

-- 2 utilisateurs (empreintes générées avec password_hash)
INSERT INTO utilisateur (identifiant, mdp_hash) VALUES
('alice', '$2y$10$PfcJzKdLRssCLfoRFa4cduhIiVp10/YNp0af1tk5/rXmaJKOSTpua'),
('bob',   '$2y$10$ORL3EeI1bg2y9/P7RGj9dO.Rot6CSpc5aPvlQjoTi/f82X9IGeks.');

-- 3 listes : 2 pour alice (id 1), 1 pour bob (id 2)
INSERT INTO liste (nom, utilisateur_id) VALUES
('Cours BTS SIO', 1),
('Maison', 1),
('Projet perso', 2);

-- 15 tâches : tous les statuts, toutes les priorités,
-- avec et sans échéance, avec et sans description
INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES
-- Liste 1 : Cours BTS SIO (alice)
(1, 'Réviser les requêtes préparées', 'Chapitre 8 du cours PHP', 'haute', 'en_cours', '2026-12-02'),
(1, 'Finir le TP sessions', NULL, 'haute', 'a_faire', '2026-12-05'),
(1, 'Lire le chapitre sur PDO', 'Partie 8.1 à 8.5', 'normale', 'terminee', '2026-11-20'),
(1, 'Préparer l''oral du projet', NULL, 'normale', 'a_faire', '2026-12-15'),
(1, 'Rendre le dossier de compréhension', 'À compléter à chaque étape', 'haute', 'a_faire', '2026-12-20'),
(1, 'Installer WampServer', NULL, 'basse', 'terminee', NULL),
(1, 'Tester <b>test</b> en gras', 'Tâche pour vérifier l''échappement (S2)', 'basse', 'a_faire', NULL),
-- Liste 2 : Maison (alice)
(2, 'Faire les courses', 'Lait, pain, œufs', 'normale', 'a_faire', '2026-11-29'),
(2, 'Payer la facture d''électricité', NULL, 'haute', 'en_cours', '2026-11-30'),
(2, 'Ranger le garage', NULL, 'basse', 'a_faire', NULL),
(2, 'Réparer la porte', 'Acheter des vis', 'normale', 'terminee', '2026-11-15'),
-- Liste 3 : Projet perso (bob)
(3, 'Créer un site portfolio', 'HTML et CSS', 'haute', 'en_cours', '2026-12-10'),
(3, 'Acheter un nom de domaine', NULL, 'normale', 'a_faire', '2026-12-01'),
(3, 'Choisir un hébergeur', NULL, 'basse', 'terminee', NULL),
(3, 'Écrire la page À propos', 'Courte présentation', 'basse', 'a_faire', '2026-12-18');