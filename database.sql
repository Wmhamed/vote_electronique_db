-- Partie 1 : Base de données (4 pts)
-- Création de la base de données vote_electronique_db

CREATE DATABASE IF NOT EXISTS vote_electronique_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE vote_electronique_db;

-- Table candidats
CREATE TABLE IF NOT EXISTS candidats (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(100) NOT NULL,
    photo    VARCHAR(255),
    programme TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table votes
CREATE TABLE IF NOT EXISTS votes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    id_etudiant VARCHAR(20) NOT NULL UNIQUE,   -- UNIQUE empêche le double vote
    id_candidat INT NOT NULL,
    date_vote   DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_candidat FOREIGN KEY (id_candidat)
        REFERENCES candidats(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insérer au moins 3 candidats de test
INSERT INTO candidats (nom, photo, programme) VALUES
(
    'Amina Benali',
    'https://i.pravatar.cc/150?img=47',
    'Mon programme est axé sur l''amélioration des conditions d''études : accès Wi-Fi dans tous les espaces, salles de révision 24h/24 et un système de tutorat entre étudiants.'
),
(
    'Youssef El Amrani',
    'https://i.pravatar.cc/150?img=12',
    'Je m''engage à créer un club entrepreneuriat, organiser des ateliers professionnels mensuels et négocier des partenariats avec des entreprises locales pour les stages.'
),
(
    'Sara Moussaoui',
    'https://i.pravatar.cc/150?img=32',
    'Priorité au bien-être étudiant : espace détente rénové, activités sportives et culturelles élargies, et une cellule d''écoute psychologique disponible pour tous.'
),
(
    'Karim Tazi',
    'https://i.pravatar.cc/150?img=8',
    'Pour une promotion plus solidaire : système d''entraide académique, banque de cours partagés et organisation de journées d''intégration pour les nouveaux étudiants.'
);
