<?php
session_start();
include 'connexion.inc.php'; // Inclure le fichier de connexion
$sql = "SELECT id, nom, prix, photo FROM articles";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - dbecom</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 10px; }
        img { width: 100px; height: auto; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <h1>Liste des articles</h1>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Détails</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><img src='" . htmlspecialchars($row["photo"]) . "' alt='" . htmlspecialchars($row["nom"]) . "'></td>";
                    echo "<td>" . htmlspecialchars($row["nom"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["prix"]) . " €</td>";
                    // Lien vers la page catalogue avec l'ID de l'article
                    echo "<td><a href='catalogue.php?id=" . $row["id"] . "'>Voir détails</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Aucun article trouvé.</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
<?php include 'footer.php'; ?>
</html>
