<?php session_start(); include 'connexion.inc.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Inscription Client</title>
</head>
<body>
<?php include 'header.php'; ?>

    <h1>Inscription</h1>
    <form action="insertion.php" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required><br><br>

        <label for="adresse">Adresse :</label>
        <input type="text" id="adresse" name="adresse"><br><br>

        <label for="ville">Ville :</label>
        <input type="text" id="ville" name="ville"><br><br>

        <label for="email">E-mail :</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="passwrd">Mot de passe :</label>
        <input type="password" id="passwrd" name="passwrd" required><br><br>

        <button type="submit">S'enregistrer</button>
    </form>
    <p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</body>
<?php include 'footer.php'; ?>
</html>
