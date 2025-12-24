<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'VENDEDOR') {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panel Vendedor</title>
</head>
<body>

<h2>Bienvenido Vendedor</h2>
<p>Usuario: <?= $_SESSION['nombres'] ?></p>

<ul>
    <li><a href="venta.php">Registrar Ventas</a></li>
    <li><a href="logout.php">Cerrar Sesión</a></li>
</ul>

</body>
</html>
