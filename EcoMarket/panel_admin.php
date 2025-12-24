<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'ADMIN') {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
</head>
<body>

<h2>Bienvenido Administrador</h2>
<p>Usuario: <?= $_SESSION['nombres'] ?></p>

<ul>
    <li><a href="materiales.php">Gestionar Materiales</a></li>
    <li><a href="venta.php">Registrar Ventas</a></li>
    <li><a href="logout.php">Cerrar Sesión</a></li>
</ul>

</body>
</html>
