<?php
require "../connexion.php";
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: ../login.php');
    exit;
}


if (!isset($_GET["id"])) {
    echo '<p class="empty">ID du produit non spécifié.</p>';
}

$id = $_GET["id"];

$sql = "SELECT * FROM produit WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":id", $id);
$stmt->execute();

$produit = $stmt->fetch();

if (!$produit) {
    echo '<p class="empty">Produit introuvable.</p>';

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du produit</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('../back.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        .empty {
    text-align: center;
    padding: 20px;
    font-size: 18px;
}
        .container {
            margin-top: 120px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .product-image {
            text-align: center;
        }
        .product-image img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}


        .product-info {
            margin-top: 20px;
        }

        .product-info h3 {
            margin: 10px 0;
        }

        .price {
            color: #00ff99;
            font-weight: bold;
            font-size: 18px;
            margin-top: 10px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #ffffff;
            background: rgba(70,120,255,0.8);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-link:hover {
            background: rgba(70,120,255,1);
        }
    </style>
</head>
<body>

<?php require("header.php"); ?>

<div class="container">
    <h2>Détails du Produit</h2>

    <div class="product-image">
        <img src="../images/<?php echo $produit["image"]; ?>">
    </div>

    <div class="product-info">
        <h3><?php echo $produit["nom"]; ?></h3>
        <p><?php echo ($produit["description"]); ?></p>
        <p class="price">Prix : <?php echo $produit["prix"]; ?> DH</p>
    </div>

    <a class="back-link" href="produits.php">Retour à la liste</a>
</div>
<?php require("footer.php"); ?>

</body>
</html>
