<?php 
session_start();
include 'connexion.inc.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Tri par catégorie - dbecom</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Catégories de produits</h1>
        <form action="tri.php" method="GET">
            <select name="type_produit" onchange="this.form.submit()">
                <option value="">-- Choisir une catégorie --</option>
                <option value="Electronique">Electronique</option>
                <option value="Electroménager">Electroménager</option>
                <option value="Vetement">Vetement</option>
                <option value="Joué">joue</option>
            </select>
        </form>

        <?php
        if (isset($_GET['type_produit']) && !empty($_GET['type_produit'])) {
            $type = $_GET['type_produit'];
            
            // Ajout de "photo" dans la requête SQL
            $sql = "SELECT nom, type, prix, photo FROM articles WHERE type = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $type);
            $stmt->execute();
            $result = $stmt->get_result();

            echo "<table>
                    <tr><th>Aperçu</th><th>Nom</th><th>Catégorie</th><th>Prix</th></tr>";

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td><img src='images/{$row['photo']}' class='img-article' alt='Produit'></td>
                        <td>" . htmlspecialchars($row['nom']) . "</td>
                        <td>" . htmlspecialchars($row['type']) . "</td>
                        <td>{$row['prix']} €</td>
                      </tr>";
            }
            echo "</table>";
        }
        ?>
<?php include 'footer.php'; ?>
