<?php
require '../connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];

    if (!empty($nom)) {
        $stmt = $pdo->prepare("INSERT INTO categorie (nom) VALUES (:nom)");
        $stmt->bindValue(':nom', $nom);
        $stmt->execute();
        header('Location: gestion_categories.php');
        exit;
    } else {
        $error = "Le nom de la catégorie ne peut pas être vide.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une catégorie</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('../back.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            margin: 0; padding: 0;
        }
        .container {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            margin: 120px auto;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            box-sizing: border-box;
            text-align: center;
        }
        input[type="text"] {
            width: 90%;
            padding: 8px;
            border-radius: 8px;
            border: none;
            margin-bottom: 15px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: rgba(100, 255, 100, 0.8);
            color: black;
            padding: 10px 20px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #00cc66;
            color: white;
        }
        .error {
            color: #ff6666;
            margin-bottom: 15px;
        }
        .btn-delete {
        background-color: rgba(255, 70, 70, 0.8);
        color: white;
    }
    .btn {
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        margin: 2px;
        display: inline-block;
        transition: 0.3s ease;
    }

    .btn-delete:hover {
        background-color: red;
    }
    </style>
</head>
<body>
<?php require("header.php"); ?>

    <div class="container">
        <h1>Ajouter une catégorie</h1>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="">
            <input type="text" name="nom" placeholder="Nom de la catégorie" >
            <br>
            <input type="submit" value="Ajouter"><br><br><a href="gestion_categories.php" class="btn btn-delete">Retour à la gestion des catégories</a>
        </form>
        
    </div>

</body>

</html>
