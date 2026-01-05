<?php
session_start();
include 'connexion.inc.php';

// 1. Vérifier si le client est connecté
if (!isset($_SESSION['client_id'])) {
    header("Location: connexion.php");
    exit();
}

$client_id = $_SESSION['client_id'];

// 2. Si le panier est validé, on enregistre dans la DB
if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    $date = date("Y-m-d");
    
    // Insertion dans la table commandes
    $conn->query("INSERT INTO commandes (id_client, date_commande) VALUES ($client_id, '$date')");
    $id_commande = $conn->insert_id;

    // Insertion des lignes de commandes
    foreach ($_SESSION['panier'] as $id_art => $qte) {
        $res = $conn->query("SELECT prix FROM articles WHERE id=$id_art");
        $art = $res->fetch_assoc();
        $total_ligne = $art['prix'] * $qte;
        
        $conn->query("INSERT INTO ligne_commandes (id_commande, id_article, quantite, total) 
                      VALUES ($id_commande, $id_art, $qte, $total_ligne)");
    }
    
    // Vider le panier après validation
    unset($_SESSION['panier']);
    $message = "Commande n°$id_commande validée avec succès !";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Mes Commandes</title>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <!-- Votre contenu ici -->
</div>


    <div class="container">
        <h1>Historique de vos commandes</h1>
        <?php if(isset($message)) echo "<p style='color:green'>$message</p>"; ?>

        <table>
            <tr><th>N° Commande</th><th>Date</th><th>Actions</th></tr>
            <?php
            $res = $conn->query("SELECT * FROM commandes WHERE id_client = $client_id ORDER BY id DESC");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>#{$row['id']}</td>
                        <td>{$row['date_commande']}</td>
                        <td><button onclick='window.print()' class='btn btn-add'>Imprimer le bon</button></td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
<?php include 'footer.php'; ?>
</html>
