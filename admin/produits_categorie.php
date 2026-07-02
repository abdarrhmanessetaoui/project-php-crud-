<?php
require '../connexion.php';
if (!isset($_GET['id'])) {
    echo "Catégorie non spécifiée.";
    exit;
}
$id_categorie = $_GET['id'];
// les infos de la categorie
$stmtCat = $pdo->prepare("SELECT * FROM categorie WHERE id = :id");
$stmtCat->bindValue(':id', $id_categorie);
$stmtCat->execute();
$categorie = $stmtCat->fetch();

if (!$categorie) {
    echo "Catégorie introuvable.";
    exit;
}
// les produits de categorie
$stmt = $pdo->prepare("SELECT * FROM produit WHERE id_categorie = :id");
$stmt->bindValue(':id', $id_categorie);
$stmt->execute();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Produits de la catégorie</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', sans-serif;
        background: url('../back.jpg') no-repeat center center fixed;
        background-size: cover;
        color: white;
    }

    .container {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        width: 90%;
        max-width: 900px;
        margin: 120px auto 30px auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        box-sizing: border-box;
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255,255,255,0.05);
        color: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    th {
        background: rgba(255,255,255,0.15);
    }

    tr:hover {
        background: rgba(255,255,255,0.05);
    }

    img {
        width: 80px;
        height: auto;
        border-radius: 5px;
    }

    .btn-back {
        background-color: rgba(100, 100, 255, 0.8);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        display: inline-block;
        border-radius: 8px;
        margin-top: 20px;
        transition: 0.3s ease;
    }

    .btn-back:hover {
        background-color: #3333cc;
    }
    </style>
</head>
<body>
<?php require("header.php"); ?>

<div class="container">
    <h1>Produits de la catégorie : <?php echo $categorie['nom'] ?></h1>
    <table>
        <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Description</th>
            <th>Image</th>
        </tr>
        <?php 
while ($prod = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $prod['nom'] . "</td>";
    echo "<td>" . $prod['prix'] . " DH</td>";
    echo "<td>" . $prod['description'] . "</td>";
    echo "<td>";
    if (!empty($prod['image'])) {
        echo '<img src="../images/' . $prod['image'] .'">';
    } else {
        echo "Aucun";
    }
    echo "</td>";
    echo "</tr>";
}
?>
    </table>
    <div style="text-align:center;">
        <a href="gestion_categories.php" class="btn-back">Retour aux catégories</a>
    </div>
</div>
<?php require("footer.php"); ?>
</body>
</html>
