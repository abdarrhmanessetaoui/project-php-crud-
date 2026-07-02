<?php
require '../connexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM categorie WHERE id = :id");
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: gestion_categories.php");
    exit;
}
?>
