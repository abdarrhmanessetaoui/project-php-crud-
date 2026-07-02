<?php
require '../connexion.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $categorie_id = $_POST['categorie'];

    // Check if an image was uploaded
    if (!empty($_FILES['image']['name'])) {
        // Temporary path of the uploaded file
        $temporaryFilePath = $_FILES['image']['tmp_name'];

        // Original file name
        $imageName = $_FILES['image']['name'];

        // Target folder where image will be saved
        $targetDirectory = '../images/';

        // Full path to save the image
        $targetFilePath = $targetDirectory . $imageName;

        // Move the uploaded file to the target folder
        if (move_uploaded_file($temporaryFilePath, $targetFilePath)) {
            // File moved successfully, ready to store in database
            $image = $imageName;
        } else {
            $error = "Erreur lors du téléchargement de l'image.";
        }
    } else {
        // No image uploaded, can be empty string or null
        $image = '';
    }

    // If no previous error
    if (empty($error)) {
        // Check if all required fields are filled
        if (!empty($nom) && !empty($description) && !empty($prix) && !empty($categorie_id)) {
            // Prepare and execute insert query
            $stmt = $pdo->prepare("INSERT INTO produit (nom, description, prix, image, id_categorie) VALUES (:nom, :desc, :prix, :image, :cat)");
            $stmt->bindValue(':nom', $nom);
            $stmt->bindValue(':desc', $description);
            $stmt->bindValue(':prix', $prix);
            $stmt->bindValue(':image', $image);
            $stmt->bindValue(':cat', $categorie_id);
            $stmt->execute();

            // Redirect after successful insertion
            header('Location: gestion_produits.php');
            exit;
        } else {
            $error = "Tous les champs doivent être remplis.";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <style>
 /* Body */
body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background: url('../back.jpg') no-repeat center center fixed;
  background-size: cover;

  display: flex;
  flex-direction: column;
  min-height: 100vh;
  color: white;
}

/* Form container */
form {
  flex: 1; /* take available space */
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  padding: 40px;
  border-radius: 15px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
  display: flex;
  flex-direction: column;
  gap: 15px;
  box-sizing: border-box;

  margin: 40px auto; /* center horizontally with margin top/bottom */
}

/* Heading */
form h2 {
  text-align: center;
  margin: 0 0 10px 0;
  color: white;
}

/* Inputs */
form input[type="text"],
form input[type="number"],
form select,
form textarea,
form input[type="file"] {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border: none;
  border-radius: 10px;
  padding: 12px;
  font-size: 14px;
  width: 100%;
  box-sizing: border-box;
}

form input::placeholder,
form textarea::placeholder {
  color: #eee;
}

form textarea {
  resize: vertical;
}

/* Submit button */
form input[type="submit"] {
  background: white;
  color: #333;
  font-weight: bold;
  border: none;
  border-radius: 10px;
  padding: 12px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

form input[type="submit"]:hover {
  background: #eee;
}


/* Error */
.error {
  color: #ffb3b3;
  text-align: center;
  margin-top: 10px;
}

    </style>
</head>
<body>
<?php require("header.php"); ?>
<br><br><br><br>
<form method="POST" enctype="multipart/form-data" action="">
    <h2>Ajouter un produit</h2>
    
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    
    <input type="text" name="nom" placeholder="Nom du produit" required>
    <textarea name="description" placeholder="Description" rows="4" required></textarea>
    <input type="number" step="0.01" name="prix" placeholder="Prix" required>
    
    <select name="categorie" required>
        <option value=""style='background-color: #222; color: white;'disabled selected>Sélectionner une catégorie</option>
        <?php
        $cats = $pdo->prepare("SELECT id, nom FROM categorie");
        $cats->execute();
        while ($cat = $cats->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='" . $cat['id'] . "'  style='background-color: #222; color: white;'>" . $cat['nom'] . "</option>";

        }
        ?>
    </select>
    
    <input type="file" name="image">
    
    <input type="submit" value="Ajouter">
    <a href="gestion_produits.php" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#ffd700; color:#000; border-radius:10px; text-decoration:none; font-weight:bold;">Retour à la gestion des produits</a>

</form>

<div><?php require("footer.php"); ?></div>
</body>
</html>
