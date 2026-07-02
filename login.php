<?php
require 'connexion.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM utilisateur WHERE email = :email AND mot_de_passe = :password";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':password', $password);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        
        if ($user['role'] === 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: client/produits.php');
        }
    }
     else {
        $error = "Email ou mot de passe incorrect."; 
     }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
/* === Body === */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url('back.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    color: white;
}

/* === Login Form Container === */
form {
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
}

/* === Heading === */
form h2 {
    text-align: center;
    color: white;
    margin-bottom: 10px;
}

/* === Input Fields === */
form input[type="text"],
form input[type="password"] {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
}

form input::placeholder {
    color: #eee;
}

/* === Submit Button === */
form button {
    background: white;
    color: #333;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    padding: 12px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form button:hover {
    background: #eee;
}

/* === Error Message === */
.error {
    color: #ffb3b3;
    text-align: center;
    margin-top: 10px;
}
</style>

</head>
<body>

  
    <form method="post" action="">
    <h2>Connexion</h2>
        <input type="text" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Mot de passe" required><br>
        <button type="submit">Se connecter</button>
        
    <?php

if ($error != "") {
    echo "<p class='error'>$error</p>";
}
?>
    </form>


</body>

</html>