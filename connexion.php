<?php session_start(); include 'connexion.inc.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Client</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
    <h1>Connexion</h1>
    <form action="traitement.php" method="POST">
        <label for="email">E-mail :</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="passwrd">Mot de passe :</label>
        <input type="password" id="passwrd" name="passwrd" required><br><br>

        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</body>
<?php include 'footer.php'; ?>
</html>
