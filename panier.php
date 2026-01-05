<?php
session_start();
include 'connexion.inc.php';

// Ajouter un article au panier
if (isset($_POST['ajouter'])) {
    $id = $_POST['id_article'];
    $qte = $_POST['quantite'];
    
    // Initialiser le panier s'il n'existe pas
    if (!isset($_SESSION['panier'])) { $_SESSION['panier'] = []; }
    
    // Si l'article existe déjà, on ajoute la quantité
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] += $qte;
    } else {
        $_SESSION['panier'][$id] = $qte;
    }
}

// Supprimer un article
if (isset($_GET['del'])) {
    unset($_SESSION['panier'][$_GET['del']]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Mon Panier</title>
</head>
<body>
<?php include 'header.php'; ?>

    <div class="container">
        <h1>Votre Panier</h1>
        <table>
            <tr><th>Article</th><th>Prix Unit.</th><th>Quantité</th><th>Total</th><th>Action</th></tr>
            <?php
            $grandTotal = 0;
            if (!empty($_SESSION['panier'])) {
                foreach ($_SESSION['panier'] as $id => $qte) {
                    $res = $conn->query("SELECT nom, prix FROM articles WHERE id=$id");
                    $art = $res->fetch_assoc();
                    $sousTotal = $art['prix'] * $qte;
                    $grandTotal += $sousTotal;
                    echo "<tr>
                            <td>{$art['nom']}</td>
                            <td>{$art['prix']} €</td>
                            <td>$qte</td>
                            <td>$sousTotal €</td>
                            <td><a href='panier.php?del=$id' class='btn btn-del'>Supprimer</a></td>
                          </tr>";
                }
            }
            ?>
            <tr><td colspan="3"><strong>TOTAL GÉNÉRAL</strong></td><td colspan="2"><strong><?php echo $grandTotal; ?> €</strong></td></tr>
        </table>
        <br>
        <a href="commandes.php" class="btn btn-cmd" style="text-align:center">Valider la commande</a>
    </div>
</body>
<?php include 'footer.php'; ?>
</html>
