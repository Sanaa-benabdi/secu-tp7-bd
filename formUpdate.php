<?php
// TP7 - Exercice 14 : Formulaire de modification
// Cours Chapitre 5 : utilisation de la méthode POST
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Définition de l'encodage des caractères -->
    <meta charset="UTF-8">

    <!-- Titre de la page -->
    <title>Modifier une personne</title>
</head>
<body>

    <!-- Formulaire permettant de modifier une personne existante -->
    <!-- Les données sont envoyées à updatePerson.php avec POST -->
    <form action="updatePerson.php" method="POST">

        <!-- Saisie de l'identifiant de la personne à modifier -->
        <p>
            <label for="form_id">ID :</label>
            <input type="number" name="valId" id="form_id"
                   min="1" required>
        </p>

        <!-- Saisie du nouveau nom -->
        <p>
            <label for="form_nom">Nom :</label>
            <input type="text" name="valNom" id="form_nom"
                   required>
        </p>

        <!-- Saisie du nouveau prénom -->
        <p>
            <label for="form_prenom">Prénom :</label>
            <input type="text" name="valPrenom" id="form_prenom"
                   required>
        </p>

        <!-- Saisie du nouveau nombre de points -->
        <p>
            <label for="form_points">Points :</label>
            <input type="number" name="valPoints"
                   id="form_points" step="any" required>
        </p>

        <!-- Bouton qui envoie les données pour effectuer la modification -->
        <input type="submit" value="Modifier">

        <!-- Lien permettant de revenir à la page principale -->
        <a href="index.php">Annuler</a>

    </form>

</body>
</html>