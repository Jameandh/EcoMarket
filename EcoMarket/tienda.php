<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['idCliente'])) {
    header("Location: login_cliente.php");
    exit;
}

$materiales = sqlsrv_query($conn, "SELECT idMaterial, nombre, precioUnitario FROM Materiales");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tienda - EcoMarket</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <img src="img/logo.png" class="logo">

    <h2>🛒 Tienda EcoMarket</h2>
    <p>Bienvenido, <strong><?= $_SESSION['nombres'] ?></strong></p>

    <form action="comprar.php" method="POST">

        <select name="idMaterial" required>
            <option value="">Seleccione material</option>
            <?php while ($m = sqlsrv_fetch_array($materiales, SQLSRV_FETCH_ASSOC)) { ?>
                <option value="<?= $m['idMaterial'] ?>">
                    <?= $m['nombre'] ?> - S/ <?= $m['precioUnitario'] ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" name="cantidad" step="0.1" placeholder="Cantidad" required>

        <button type="submit">Comprar</button>
    </form>

    <a href="logout_cliente.php" class="link">Cerrar sesión</a>
</div>

</body>
</html>