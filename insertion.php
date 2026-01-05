<?php
session_start();
include 'connexion.inc.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $ville = $_POST['ville'];
    $email = $_POST['email'];
    // Hachage du mot de passe avant insertion (bonne pratique de sécurité)
    $passwrd = password_hash($_POST['passwrd'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO clients (nom, prenom, adresse, ville, email, passwrd) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nom, $prenom, $adresse, $ville, $email, $passwrd);

    if ($stmt->execute()) {
        echo "<h2>Inscription réussie !</h2>";
        echo "<p>Votre compte a bien été créé. Vous pouvez maintenant vous <a href='connexion.php'>connecter</a>.</p>";
    } else {
        echo "Erreur lors de l'inscription : " . $conn->error;
    }

    $stmt->close();
}
$conn->close();
?>
<?php include 'footer.php'; ?>