<?php
// TP7, exercice 12 : afficher les enregistrements de la table PERSON.
// Cours Chapitre 5, slides 80-86 : connexion PDO, SELECT et récupération des résultats.
require_once "db.php";

$stmt = $pdo->query("SELECT * FROM person");
$persons = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Persons</title></head>
<body>
<h1>Result:</h1>
<table border="1">
    <tr><th>ID</th><th>NOM</th><th>PRENOM</th><th>POINTS</th></tr>
    <?php foreach ($persons as $person): ?>
    <tr>
        <td><?= htmlspecialchars((string)$person["id"]) ?></td>
        <td><?= htmlspecialchars($person["nom"]) ?></td>
        <td><?= htmlspecialchars($person["prenom"]) ?></td>
        <td><?= htmlspecialchars((string)$person["points"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php">Retour</a></p>
</body>
</html>