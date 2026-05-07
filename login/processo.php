<?php

session_start();

if (!isset($_SESSION['usuario'])) {

    header("Location: login.php");
    exit;
}

?>

<h1>Área protegida</h1>

<p>
    Bem-vinda,
    <?= $_SESSION['usuario']; ?>
</p>

<a href="logout.php">Sair</a>


