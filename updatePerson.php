<?php
// TP7, exercice 14 : modifier les informations de la personne identifiée par ID.
// Cours Chapitre 5, slides 95-99 : requête UPDATE avec PDO.
require_once "db.php";

$valId = $_POST["valId"] ?? "";
$valNom = trim($_POST["valNom"] ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = $_POST["valPoints"] ?? "";

if (!filter_var($valId, FILTER_VALIDATE_INT) || (int)$valId <= 0 ||
    $valNom === "" || $valPrenom === "" || $valPoints === "" || !is_numeric($valPoints)) {
    die("Veuillez remplir correctement tous les champs.");
}

$stmt = $pdo->prepare(
    "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id"
);
$stmt->execute([
    ":nom" => $valNom,
    ":prenom" => $valPrenom,
    ":points" => (float)$valPoints,
    ":id" => (int)$valId
]);

// TP7, exercice 14 : redirection vers persons.php après la modification.
header("Location: persons.php");
exit;
?>
