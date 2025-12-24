<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'VENDEDOR') {
    header("Location: login.php");
}
?>

<h2>Panel Vendedor</h2>
<p>Bienvenido <?= $_SESSION['nombres'] ?></p>
<a href="venta.php">Registrar venta</a><br>
<a href="logout.php">Cerrar sesión</a>
