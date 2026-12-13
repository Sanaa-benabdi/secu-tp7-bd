<?php
// TP7, exercice 15 : supprimer la personne correspondant à l'identifiant reçu.
// Cours Chapitre 5, slides 100-103 : requête DELETE avec PDO.
require_once "db.php";

$valId = $_POST["valId"] ?? "";
if (!filter_var($valId, FILTER_VALIDATE_INT) || (int)$valId <= 0) {
    die("Identifiant invalide.");
}

$stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
$stmt->execute([":id" => (int)$valId]);

header("Location: index.php");
exit;
?>

