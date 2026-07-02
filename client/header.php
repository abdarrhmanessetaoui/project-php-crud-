<?php


$total_articles = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $quantite) {
        $total_articles += $quantite;
    }
}

?>

<style>
.site-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background-color: url(../back.jpg);
    backdrop-filter: blur(10px);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1000;
}

.site-header .logo {
    font-size: 24px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

.site-header nav {
    display: flex;
    gap: 100px;
    align-items: center;
}

.site-header nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    position: relative;
    transition: color 0.3s ease;
}

.site-header nav a:hover {
    color: #00ff99;
}

/* Panier style */
.panier-link {
    position: relative;
    padding-right: 15px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background-color: #ff4081;
    color: white;
    border-radius: 50%;
    padding: 3px 7px;
    font-size: 12px;
    font-weight: bold;
    line-height: 1;
    min-width: 18px;
    text-align: center;
}

/* Logout button */
.logout-btn {
    padding: 10px 20px;
    margin-right: 50px;
    background-color: rgba(255, 100, 100, 0.9);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background-color: rgba(255, 70, 70, 1);
}
</style>

<div class="site-header">
    <a href="produits.php" class="logo">BOUTIQUE SETTAOUI</a>
    <nav>
        <a href="produits.php">Produits</a>
        <a href="#">Categories</a>
        <a href="#">Contact</a>
        <a href="#">Blog</a>
        <a href="panier.php" class="panier-link">
            Panier
            <span class="badge"><?php echo $total_articles; ?></span>
        </a>
    </nav>
    <a href="../login.php" class="logout-btn">Déconnexion</a>
</div>
