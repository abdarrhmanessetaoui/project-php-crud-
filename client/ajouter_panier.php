
<?php

require "../connexion.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: ../login.php');
    exit;
}



if (!isset($_SESSION["panier"])) {
    $_SESSION["panier"] = array();
}

$panier = $_SESSION["panier"];

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($panier[$id])) {
        $panier[$id] = $panier[$id] + 1;
    } else {
        $panier[$id] = 1;
    }
}

$_SESSION["panier"] = $panier;

header("Location: produits.php");
exit;
?>
