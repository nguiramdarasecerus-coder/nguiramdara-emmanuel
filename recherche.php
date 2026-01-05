<?php 
session_start();
include 'connexion.inc.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Recherche - dbecom</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Recherche par budget</h1>
        <form action="recherche.php" method="GET" style="flex-direction: row; align-items: flex-end;">
            <div>
                <label>Prix Min (€)</label>
                <input type="number" name="prix_min" required>
            </div>
            <div>
                <label>Prix Max (€)</label>
                <input type="number" name="prix_max" required>
            </div>
            <button type="submit" class="btn btn-add">Filtrer</button>
        </form>

        <?php
        if (isset($_GET['prix_min']) && isset($_GET['prix_max'])) {
            $p_min = intval($_GET['prix_min']);
            $p_max = intval($_GET['prix_max']);

            // Ajout de "photo" dans la requête SQL
            $sql = "SELECT nom, prix, photo FROM articles WHERE prix BETWEEN ? AND ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $p_min, $p_max);
            $stmt->execute();
            $result = $stmt->get_result();

            echo "<table>
                    <tr><th>Aperçu</th><th>Nom</th><th>Prix</th></tr>";
            
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td><img src='images/{$row['photo']}' class='img-article' alt='Produit'></td>
                        <td>" . htmlspecialchars($row['nom']) . "</td>
                        <td>{$row['prix']} €</td>
                      </tr>";
            }
            echo "</table>";
        }
        ?>
<?php include 'footer.php'; ?>
