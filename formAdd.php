<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter une personne</title></head>
<body>
<!-- TP7, exercice 13 : formulaire d'insertion. Cours Chapitre 5, slide 90 : formulaire POST. -->
<form action="addPerson.php" method="POST">
    <label>Nom: <input type="text" name="valNom" required></label><br><br>
    <label>Prénom: <input type="text" name="valPrenom" required></label><br><br>
    <label>Points: <input type="number" step="any" name="valPoints" required></label><br><br>
    <input type="submit" value="Insérer">
</form>
<p><a href="index.php">Retour</a></p>
</body>
</html>
