
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin</title>
    <style>    body {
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
        margin: 250px auto 30px auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        box-sizing: border-box;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
    }</style>
</head>
<body>
<?php
require("header.php");
require '../connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
} ?>
    <div class="container">
        <h1>Bienvenue, <?= $_SESSION['user_role'] ?></h1>
    </div><br><br><br><br><br><br>
    <?php require("footer.php"); ?>

</body>
</html>
