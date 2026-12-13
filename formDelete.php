<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier une personne</title></head>
<body>
<!-- TP7, exercice 14 : formulaire de modification. Cours Chapitre 5, slide 97 : méthode POST. -->
<form action="updatePerson.php" method="POST">
    <label>id: <input type="number" name="valId" min="1" required></label><br><br>
    <label>Nom: <input type="text" name="valNom" required></label><br><br>
    <label>Prénom: <input type="text" name="valPrenom" required></label><br><br>
    <label>Points: <input type="number" step="any" name="valPoints" required></label><br><br>
    <input type="submit" value="Edit">
</form>
<p><a href="index.php">Retour</a></p>
</body>
</html>
