<?php
require "../connexion.php";

$motcle = "";
$page = 2;
$pp = 2;
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: ../login.php');
    exit;
}
if (isset($_GET["motcle"])) {
    $motcle = $_GET["motcle"];
}
if (isset($_GET["page"])) {
    $page = $_GET["page"];
    if ($page < 1) $page = 1;
}

$motcleRecherche = "%" . $motcle . "%";

$sql = "SELECT * FROM produit WHERE nom LIKE :motcle";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":motcle", $motcleRecherche);
$stmt->execute();



$produits = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $produits[] = $row; 
}
$total = count($produits);





$debut = ($page - 1) * $pp;
$fin = min($debut + $pp, $total);
$division = $total / $pp;             
$partie_entière =  $division;   
$reste = $total % $pp;               

if ($reste > 0) {
    $pages = $partie_entière + 1;   
} else {
    $pages = $partie_entière;        
}




?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Liste des produits</title>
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
        max-width: 600px;
        margin: 120px auto 30px auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        box-sizing: border-box;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    form {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    form input[type="text"] {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        background: rgba(255,255,255,0.3);
        color: white;
    }

    form input::placeholder {
        color: #eee;
    }

    form button {
        padding: 12px 20px;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        background: white;
        color: #333;
        cursor: pointer;
        transition: 0.3s;
    }

    form button:hover {
        background: #eee;
    }

    .product-item {
        display: flex;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .product-item img {
        width: 120px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px 0 0 15px;
    }

    .product-details {
        padding: 15px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-details h3 {
        margin: 0 0 8px 0;
    }

    .product-details p {
        margin: 0 0 5px 0;
        font-size: 14px;
        line-height: 1.3;
    }

    .price {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .btn-view {
        align-self: flex-start;
        padding: 8px 16px;
        background-color: rgba(100,255,100,0.8);
        color: white;
        border-radius: 10px;
        font-weight: bold;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .btn-view:hover {
        background-color: rgba(70,255,70,1);
    }

    .pagination {
        text-align: center;
        margin-top: 10px;
    }

    .pagination a {
        color: white;
        margin: 0 5px;
        padding: 8px 12px;
        border-radius: 10px;
        text-decoration: none;
        background: rgba(255,255,255,0.15);
        transition: background-color 0.3s ease;
        display: inline-block;
    }

    .pagination a:hover {
        background-color: rgba(255,255,255,0.3);
    }

    .pagination a.active {
        background-color: rgba(70,120,255,1);
        color: white;
        pointer-events: none;
    }

    @media (max-width: 480px) {
        .product-item {
            flex-direction: column;
            align-items: center;
        }

        .product-item img {
            width: 100%;
            height: auto;
            border-radius: 15px 15px 0 0;
        }

        .product-details {
            padding: 10px;
            text-align: center;
        }

        .btn-view {
            margin: 0 auto;
        }
    }
    .btn-panier {
    align-self: flex-start;
    padding: 8px 16px;
    background-color: rgba(255, 100, 100, 0.8);
    color: white;
    border-radius: 10px;
    font-weight: bold;
    text-decoration: none;
    margin-top: 5px;
    transition: background-color 0.3s ease;
}

.btn-panier:hover {
    background-color: rgba(255, 70, 70, 1);
}

    </style>
</head>
<body>

<?php require("header.php"); ?>

<?php
echo '<div class="container">';

echo '<form method="get" action="">';
echo '<input type="text" name="motcle" value="' . $motcle . '" placeholder="Recherche...">';
echo '<button type="submit">Rechercher</button>';
echo '</form>';

if ($total == 0) {
    echo "<p style='text-align:center;'>Aucun produit trouvé.</p>";
} else {
    for ($i = $debut; $i < $fin; $i++) {
        $prod = $produits[$i];
        echo '<div class="product-item">';
        echo '<img src="../images/' . $prod["image"] . '" alt="' . $prod["nom"] . '">';
        echo '<div class="product-details">';
        echo '<h3>' . $prod["nom"] . '</h3>';
        echo '<a class="btn-view" href="details.php?id=' . $prod["id"] . '">Voir détails</a>';
        echo '<a class="btn-panier" href="ajouter_panier.php?id=' . $prod["id"] . '">Ajouter au panier</a>';
        echo '</div>';
        echo '</div>';
    }






    echo '<div class="pagination">';
    for ($p = 1; $p <= $pages; $p++) {
        if ($p == $page) {
            $activeClass = 'active';
        } else {
            $activeClass = '';
        }
        echo '<a class="' . $activeClass . '" href="?motcle=' . $motcle . '&page=' . $p . '">' . $p . '</a>';
    }
    
    echo '</div>';








}

echo '</div>';
?>



<?php require("footer.php"); ?>

</body>
</html>

