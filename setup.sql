-- TP7 : préparation de la base de données et de la table PERSON.
CREATE DATABASE IF NOT EXISTS db_persons;
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id INT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- Quelques lignes d'exemple pour pouvoir vérifier l'affichage.
INSERT INTO person (id, nom, prenom, points)
SELECT 1, 'JOHN', 'DOE', 18.0
WHERE NOT EXISTS (SELECT 1 FROM person WHERE id = 1);

INSERT INTO person (id, nom, prenom, points)
SELECT 2, 'BOB', 'CARLTON', 9.0
WHERE NOT EXISTS (SELECT 1 FROM person WHERE id = 2);

INSERT INTO person (id, nom, prenom, points)
SELECT 3, 'RAYANE', 'SMITH', 13.0
WHERE NOT EXISTS (SELECT 1 FROM person WHERE id = 3);
