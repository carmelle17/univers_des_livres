-- Création de la base de données
CREATE DATABASE IF NOT EXISTS bibliotheque;

USE bibliotheque;

-- ==========================
-- Table des livres
-- ==========================

CREATE TABLE livres (

id INT AUTO_INCREMENT PRIMARY KEY,

titre VARCHAR(150) NOT NULL,

auteur VARCHAR(100) NOT NULL,

description TEXT,

maison_edition VARCHAR(100),

nombre_exemplaire INT

);

-- ==========================
-- Table des lecteurs
-- ==========================

CREATE TABLE lecteurs (

id INT AUTO_INCREMENT PRIMARY KEY,

nom VARCHAR(100),

prenom VARCHAR(100),

email VARCHAR(100)

);

-- ==========================
-- Table liste de lecture
-- ==========================

CREATE TABLE liste_lecture (

id INT AUTO_INCREMENT PRIMARY KEY,

id_livre INT,

id_lecteur INT,

date_emprunt DATE,

date_retour DATE,

FOREIGN KEY (id_livre) REFERENCES livres(id),

FOREIGN KEY (id_lecteur) REFERENCES lecteurs(id)

);

-- ==========================
-- Insertion des livres
-- ==========================

INSERT INTO livres
(titre,auteur,description,maison_edition,nombre_exemplaire)

VALUES

(
'Le Petit Prince',
'Antoine de Saint-Exupéry',
'Conte poétique racontant le voyage d''un jeune prince.',
'Gallimard',
12
),

(
'L''Étranger',
'Albert Camus',
'Roman mettant en scène Meursault face à l''absurdité de la vie.',
'Gallimard',
8
),

(
'Les Misérables',
'Victor Hugo',
'Roman historique retraçant le parcours de Jean Valjean.',
'Hachette',
15
),

(
'Notre-Dame de Paris',
'Victor Hugo',
'Roman historique autour de la cathédrale Notre-Dame.',
'Le Livre de Poche',
10
),

(
'Harry Potter à l''école des sorciers',
'J. K. Rowling',
'Les aventures d''un jeune sorcier dans une école de magie.',
'Gallimard Jeunesse',
20
);