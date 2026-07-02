<footer class="main-footer">
    <p>&copy; <?php echo date("Y"); ?> Boutique Settaoui. Tous droits réservés.</p>
</footer>
<style>
.main-footer {
    background-color: url(../back.jpg);
    color: white;
    padding: 20px 10px;
    text-align: center;
    margin-top: 50px;
    font-family: 'Segoe UI', sans-serif;
    backdrop-filter: blur(10px);

}
</style>
<?php

 if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: ../login.php');
    exit;
}
?>
