<?php

require "../connexion.php";
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'clear') {
        if (isset($_SESSION["panier"])) {
            unset($_SESSION["panier"]);
        }
        header("Location: panier.php");
        exit;
    }
}

if (isset($_SESSION["panier"])) {
    $panier = $_SESSION["panier"];
} else {
    $panier = array();
}


$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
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
    max-width: 700px;
    margin: 250px auto 30px auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    box-sizing: border-box;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
    color: white;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    overflow: hidden;
    margin-top: 20px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background-color: rgba(70, 120, 255, 0.7);
    color: white;
}

td {
    background-color: rgba(255,255,255,0.05);
    color: white;
}

tr:nth-child(even) td {
    background-color: rgba(255,255,255,0.1);
}

strong {
    color: #ffeb3b;
}

.empty {
    text-align: center;
    padding: 20px;
    font-size: 18px;
}

.back-btn, .clear-btn {
    display: inline-block;
    margin-top: 20px;
    margin-left: 20px;
    padding: 10px 20px;
    text-decoration: none;
    font-weight: bold;
    border-radius: 10px;
    transition: background-color 0.3s ease;
}

.back-btn {
    background-color: rgba(0, 150, 255, 0.8);
    color: white;
}

.back-btn:hover {
    background-color: rgba(0, 120, 220, 1);
}

.clear-btn {
    background-color: rgba(255, 80, 80, 0.8);
    color: white;
    margin-left: 10px;
}

.clear-btn:hover {
    background-color: rgba(255, 50, 50, 1);
}
</style>

</head>
<body>
<?php require("header.php"); ?>

<div class="container">
    <h1>Contenu du panier</h1>

    <?php
if (empty($panier)) {
    echo '<p class="empty">Votre panier est vide.</p>';
} else {
    $total = 0;
    echo '<table>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>';

    foreach ($panier as $id => $quantite) {
        $stmt = $pdo->prepare("SELECT * FROM produit WHERE id = :id");
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        $prod = $stmt->fetch();

        $sousTotal = $prod["prix"] * $quantite;
        $total += $sousTotal;

        echo '<tr>
                <td>' . $prod["nom"] . '</td>
                <td>' . $quantite . '</td>
                <td>' . $prod["prix"] . ' DH</td>
                <td>' . $sousTotal . ' DH</td>
            </tr>';
    }

    echo '<tr>
            <td colspan="3"><strong>Total</strong></td>
            <td><strong>' . $total . ' DH</strong></td>
          </tr>
        </table>
        <a href="?action=clear" class="clear-btn">Vider le panier</a>';
}
echo '<a href="produits.php" class="back-btn">Retour vers les produits</a>';
?>

</div>



</body><br><br><br><br><br><br><br><br><br><br><br><br>
<?php require("footer.php"); ?>
</html>
