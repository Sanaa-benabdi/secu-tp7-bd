<?php
// TP7, exercice 16 : page principale qui regroupe les opérations de gestion.
// Cours Chapitre 5, slides 80-86 : SELECT avec PDO et récupération des résultats.
require_once "db.php";

$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
$persons = $stmt->fetchAll();

$numberOfPersons = count($persons);
$totalPoints = 0;
foreach ($persons as $person) {
    $totalPoints += (float)$person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des personnes</title>
    <!-- TP7 : feuille de style style.css. -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1>Gestion des personnes</h1>
    <table>
        <thead>
            <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
        </thead>
        <tbody>
        <?php if ($numberOfPersons === 0): ?>
            <tr><td colspan="4" class="empty">Aucune personne dans la table PERSON.</td></tr>
        <?php else: ?>
            <?php foreach ($persons as $person): ?>
            <tr>
                <td><?= htmlspecialchars((string)$person["id"]) ?></td>
                <td><?= htmlspecialchars($person["nom"]) ?></td>
                <td><?= htmlspecialchars($person["prenom"]) ?></td>
                <td><?= htmlspecialchars((string)$person["points"]) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2"><?= $numberOfPersons ?> ligne(s)</td>
                <td colspan="2" class="total">Total point(s)= <?= htmlspecialchars((string)$totalPoints) ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- TP7, exercice 16 : liens vers les fonctionnalités demandées. -->
    <nav class="actions">
        <a class="button console" href="dataJson.php" target="_blank">Console Tableau</a>
        <a class="button delete" href="formDelete.php">Supprimer</a>
        <a class="button update" href="formUpdate.php">Modifier</a>
        <a class="button add" href="formAdd.php">Ajouter</a>
    </nav>
    <p><a href="persons.php">Afficher persons.php (Exercice 12)</a></p>
    <a href="dataJson.php">Afficher les données JSON</a>
</main>
</body>
</html>
