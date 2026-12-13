<?php
// TP7, exercice 16 : fournir les données de PERSON au format JSON.
// Cours Chapitre 5, slides 80-86 : lecture des données avec PDO.
require_once "db.php";
header("Content-Type: application/json; charset=utf-8");

$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
