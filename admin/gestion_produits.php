<?php
require '../connexion.php';

$stmt = $pdo->prepare(
    "SELECT produit.id, produit.nom, produit.description, produit.prix, produit.image, categorie.nom AS categorie_nom
     FROM produit
     LEFT JOIN categorie ON produit.id_categorie = categorie.id"
);
$stmt->execute();
if (isset($_GET['id'])) {
    $delete_id = $_GET['id'];
    $delete_stmt = $pdo->prepare("DELETE FROM produit WHERE id = :id");
    $delete_stmt->bindValue(':id', $delete_id);
    $delete_stmt->execute();
    header('Location: gestion_produits.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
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
        width: 95%;
        max-width: 900px;
        margin: 120px auto 30px auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        box-sizing: border-box;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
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
        vertical-align: middle;
    }

    th {
        background: rgba(255,255,255,0.15);
    }

    tr:hover {
        background: rgba(255,255,255,0.05);
    }

    .btn {
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        margin: 2px;
        display: inline-block;
        transition: 0.3s ease;
    }

    .btn-modify {
        background-color: rgba(255, 215, 0, 0.8);
        color: black;
    }

    .btn-modify:hover {
        background-color: gold;
    }

    .btn-delete {
        background-color: rgba(255, 70, 70, 0.8);
        color: white;
    }

    .btn-delete:hover {
        background-color: red;
    }

    img.thumbnail {
        max-width: 80px;
        max-height: 60px;
        border-radius: 8px;
        object-fit: cover;
    }
    </style>
</head>
<body>
<?php require("header.php"); ?>

<div class="container">
    <h1>Gestion des Produits</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix</th>
            <th>Image</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
        <?php 
while ($prod = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<tr>';
    echo '<td>' . $prod['id'] . '</td>';
    echo '<td>' . $prod['nom'] . '</td>';
    echo '<td>' . $prod['description'] . '</td>';
    echo '<td>' . $prod['prix'] . ' DH</td>';
    echo '<td>';
    if ($prod['image'] != '') {
        echo '<img src="../images/' . $prod['image'] . '" alt="Image produit" class="thumbnail">';
    } else {
        echo 'no image';
    }
    echo '</td>';
    if (isset($prod['categorie_nom'])) {
        echo '<td>' . $prod['categorie_nom'] . '</td>';
    } else {
        echo '<td>-</td>';
    }
    echo '<td>';
    echo '<a href="modifier_produit.php?id=' . $prod['id'] . '" class="btn btn-modify">Modifier</a> ';
    echo '<a href="gestion_produits.php?id=' . $prod['id'] . '" onclick="return confirm(\'Supprimer ce produit ?\')" class="btn btn-delete">Supprimer</a>';
    echo '</td>';
    echo '</tr>';
}
?>

    </table><br><br>
    <a href="dashboard.php" class="btn btn-delete">Retour à dashboard</a>
    <a href="ajouter_produit.php" class="btn btn-modify">Ajouter un produit</a>
    

</div><br><br><br>

<?php require("footer.php"); ?>
</body>
</html>
