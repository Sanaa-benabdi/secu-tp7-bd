<?php
// TP7, exercice 13 : insérer une personne dans la table PERSON.
// Cours Chapitre 5, slides 90-94 : réception POST, requête INSERT préparée avec PDO.
require_once "db.php";

$valNom = trim($_POST["valNom"] ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = $_POST["valPoints"] ?? "";

if ($valNom === "" || $valPrenom === "" || $valPoints === "" || !is_numeric($valPoints)) {
    die("Veuillez remplir correctement tous les champs.");
}

// Le schéma du TP définit ID comme clé primaire sans AUTO_INCREMENT.
$nextId = (int)$pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

$stmt = $pdo->prepare(
    "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)"
);
$stmt->execute([
    ":id" => $nextId,
    ":nom" => $valNom,
    ":prenom" => $valPrenom,
    ":points" => (float)$valPoints
]);

// TP7, exercice 13 : redirection vers persons.php après l'insertion.
header("Location: persons.php");
exit;
?>
