<?php
session_start(); // Démarrer la session pour stocker les informations de l'utilisateur
include 'connexion.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $passwrd_saisi = $_POST['passwrd'];

    $sql = "SELECT id, passwrd FROM clients WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Vérifier le mot de passe haché
        if (password_verify($passwrd_saisi, $row['passwrd'])) {
            // Connexion réussie, stocker l'ID client dans la session
            $_SESSION['client_id'] = $row['id'];
            $_SESSION['logged_in'] = true;
            $stmt->close();
            $conn->close();
            // Redirection vers la page commandes.php
            header("Location: commandes.php");
            exit();
        } else {
            // Mot de passe incorrect
            $error_message = "Mot de passe incorrect.";
        }
    } else {
        // E-mail non trouvé
        $error_message = "E-mail non trouvé.";
    }
    
    // Si échec, rediriger vers la page connexion.php avec un message d'erreur (simple redirection ici)
    $stmt->close();
    $conn->close();
    header("Location: connexion.php?error=1"); // Redirection simple
    exit();
}
?>
<?php include 'footer.php'; ?>