-- TP exos 1-2 : installer puis démarrer WampServer (cours slides 63-64)
-- TP exo 3 : ouvrir le client MySQL, mot de passe vide (cours slides 61-65)
CREATE DATABASE db_persons;   -- exo 4 : créer la BD (slides 38-39)
SHOW DATABASES;               -- exo 5 : lister les BD
USE db_persons;               -- exo 6 : sélectionner la BD
-- exo 6 : créer la table (slides 38-39). AUTO_INCREMENT ajouté :
-- sans lui, addPerson.php (qui n'envoie pas d'id) ne fonctionne pas bien
CREATE TABLE person (id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(20), prenom VARCHAR(20), points FLOAT);
SHOW TABLES;                  -- exo 7 : lister les tables
USE information_schema;       -- exo 8 : lire une table (slides 50-53)
SELECT * FROM partitions LIMIT 5;
SELECT table_catalog, table_name, avg_row_length FROM partitions LIMIT 5;
SELECT table_name FROM partitions LIMIT 5;
USE db_persons;
DESCRIBE person;              -- exo 9 : structure de la table
-- exo 10 : CRUD (slides 45-46)
INSERT INTO person VALUES (1, "JOHN", "DOE", 15);
INSERT INTO person VALUES (2, "BOB", "CARLTON", 9);
SELECT * FROM person;
SELECT nom, prenom FROM person;
DELETE FROM person WHERE id = 2;
UPDATE person SET points = 18 WHERE id = 1;
-- exo 11 : menu WampServer > phpMyAdmin
