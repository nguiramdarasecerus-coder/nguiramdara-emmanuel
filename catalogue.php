<?php
session_start();
include 'connexion.inc.php';
if (isset($_GET['id'])) {
    $article_id = intval($_GET['id']);
    $sql = "SELECT nom, description, prix, photo FROM articles WHERE id = $article_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $article = $result->fetch_assoc();
    } else {
        echo "Article non trouvé.";
        exit();
    }
} else {
    echo "Identifiant d'article manquant.";
    exit();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Catalogue - <?php echo htmlspecialchars($article['nom']); ?></title>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <!-- TITRE : Tout en haut -->
    <h1><?php echo htmlspecialchars($article['nom']); ?></h1>

    <!-- BLOC FLEX : C'est ici que l'alignement se fait -->
    <div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">

        <!-- GAUCHE : L'image seule -->
        <div style="flex: 1; min-width: 300px;">
            <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                 class="img-large" 
                 style="width: 100%; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        </div>

        <!-- DROITE : Description + Prix + Bouton -->
        <div style="flex: 2; min-width: 300px;">
            <h2 style="color: #27ae60; font-size: 2rem; margin-bottom: 10px;">
                <?php echo $article['prix']; ?> €
            </h2>
            
            <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 5px solid #3498db; margin-bottom: 20px;">
                <h3 style="margin-top: 0;">Description du produit</h3>
                <p style="line-height: 1.6; color: #555;">
                    <?php echo nl2br(htmlspecialchars($article['description'])); ?>
                </p>
            </div>

            <!-- LE BOUTON : Juste en dessous de la description -->
            <form action="panier.php" method="POST" style="display: flex; gap: 10px; align-items: center; max-width: 300px; margin: 0;">
                <input type="hidden" name="id_article" value="<?php echo $article_id; ?>">
                <label>Quantité :</label>
                <select name="quantite" class="form-control">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="2">4</option>
                    <option value="3">5</option>
                </select>
                <button type="submit" name="ajouter" class="btn btn-add">🛒 Ajouter</button>
            </form>
        </div>

    </div> <!-- Fin du bloc flex -->
</div> <!-- Fin du container -->

</body>
<?php include 'footer.php'; ?>
</html>
