<?php
require '../connexion.php';

if (!isset($_GET['id'])) {
    header('Location: gestion_produits.php');
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM produit WHERE id = :id");
$stmt->bindValue(':id', $id);
$stmt->execute();

$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    header('Location: gestion_produits.php');
    exit();
}

$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $id_categorie = $_POST['id_categorie'];
    
    if (!empty($_FILES['image']['name'])) {
        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpName, '../images/' . $imageName);
        $imageToSave = $imageName;
    } else {
        $imageToSave = $produit['image'];
    }
    

    if (!empty($nom) && !empty($description) && !empty($prix) && !empty($id_categorie) && !empty($id)) {
        $update = $pdo->prepare("UPDATE produit SET nom = :nom, description = :description, prix = :prix, id_categorie = :id_categorie, image = :image WHERE id = :id");
        $update->bindValue(':image', $imageToSave);
         $update->bindValue(':nom', $nom);
        $update->bindValue(':description', $description);
        $update->bindValue(':prix', $prix);
        $update->bindValue(':id_categorie', $id_categorie);
        $update->bindValue(':id', $id);
        $update->execute();
    
        header('Location: gestion_produits.php');
        exit();
    } else {
        $messageErreur = "Veuillez remplir tous les champs du formulaire!";
    }
    
}

$categories_stmt = $pdo->prepare("SELECT id, nom FROM categorie");
$categories_stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('../back.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            margin: 0;
            padding: 0;
        }
        .container {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            width: 95%;
            max-width: 600px;
            margin: 120px auto 30px auto;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            box-sizing: border-box;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-top: 15px;
        }
        form input[type="text"], form textarea, form select {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: none;
            box-sizing: border-box;
            margin-top: 5px;
        }
        form input[type="submit"] {
            margin-top: 20px;
            background-color: rgba(255, 215, 0, 0.8);
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            color: black;
        }
        .error {
            background-color: rgba(255, 70, 70, 0.8);
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
        }
        .back-btn {
    display: inline-block;
    margin-top: 20px;
    margin-left: -1px;
    padding: 9px 14px;       
    font-size: 12px;       
    text-decoration: none;
    font-weight: bold;
    border-radius: 6px;      /
    transition: background-color 0.3s ease;
    background-color: rgba(255, 70, 70, 0.8);
    color: white;
}

.back-btn:hover {
    background-color:rgba(255, 70, 70, 1);
}


    </style>
</head>
<body>
<?php require("header.php"); ?>

<div class="container">
    <h1>Modifier Produit</h1>

    <?php
    if (!empty($messageErreur))
    {
        echo '<div class="error">' . $messageErreur . '</div>';
    }
    ?>

    <form action="modifier_produit.php?id=<?php echo $produit['id']; ?>" method="post"enctype="multipart/form-data">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?php echo $produit['nom']; ?>" required>

        <label for="description">Description :</label>
        <textarea id="description" name="description"><?php echo $produit['description']; ?></textarea>

        <label for="prix">Prix :</label>
        <input type="text" id="prix" name="prix" value="<?php echo $produit['prix']; ?>" required>

        <label for="id_categorie">Catégorie :</label>
        <select id="id_categorie" name="id_categorie">
            <option value="">-- Choisir une catégorie --</option>
            <?php
            while ($categorie = $categories_stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($produit['id_categorie'] == $categorie['id']) {
                    $selected = 'selected';
                } else {
                    $selected = '';
                }   
                 echo '<option value="' . $categorie['id'] . '" ' . $selected . '>' . $categorie['nom'] . '</option>';
            }
            ?>
        </select>
        <label for="image">Changer l'image :</label>
<input type="file" id="image" name="image" accept="image/*">

        <a href="gestion_produits.php" class="back-btn">Retour vers les produits</a>
        <input type="submit" value="Modifier">
        
    </form>
    
</div>

<?php require("footer.php"); ?>
</body>
</html>
