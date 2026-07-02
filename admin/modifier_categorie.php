<?php
require '../connexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('Location: gestion_catégories.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM categorie WHERE id = :id");
$stmt->bindValue(':id', $id);
$stmt->execute();
$categorie = $stmt->fetch();

if (!$categorie) {
    header('Location: gestion_catégories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $update = $pdo->prepare("UPDATE categorie SET nom = :nom WHERE id = :id");
    $update->bindValue(':nom', $nom);
    $update->bindValue(':id', $id);
    $update->execute();
    header("Location: gestion_categories.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier Catégorie</title>
    <style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    height: 100%;
    font-family: 'Segoe UI', sans-serif;
    background: url('../back.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    display: flex;
    flex-direction: column;
}

main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

form {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 400px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

h2 {
    text-align: center;
    margin-bottom: 10px;
}

input[type="text"] {
    background: rgba(255,255,255,0.2);
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-size: 14px;
    color: white;
}

button {
    background: white;
    color: #333;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    padding: 12px;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    background: #eee;
}

    </style>
</head>
<body>
<?php require("header.php"); ?>
<main>
    <form method="post">
        <h2>Modifier Catégorie</h2>
        <input type="text" name="nom" value="<?php echo $categorie['nom'] ?>" required>
        <button type="submit">Enregistrer</button>
    </form>
</main>
<?php require("footer.php"); ?>
</body>

</html>
