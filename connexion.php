<?php
session_start();
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '123456');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}


?>
