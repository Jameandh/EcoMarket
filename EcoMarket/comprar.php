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
    <title>Comprar - EcoMarket</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <img src="img/logo.png" class="logo">

    <h2>🛒 Compra de Materiales</h2>
    <p>Cliente: <strong><?= $_SESSION['nombres'] ?></strong></p>

    <form action="procesar_compra.php" method="POST">

        <select name="idMaterial" required>
            <option value="">Seleccione un material</option>
            <?php while ($m = sqlsrv_fetch_array($materiales, SQLSRV_FETCH_ASSOC)) { ?>
                <option value="<?= $m['idMaterial'] ?>">
                    <?= $m['nombre'] ?> - S/ <?= $m['precioUnitario'] ?>
                </option>
            <?php } ?>
        </select>

        <input 
            type="number" 
            name="cantidad" 
            step="0.1" 
            placeholder="Cantidad" 
            required
        >

        <button type="submit">Confirmar compra</button>
    </form>

    <a href="tienda.php" class="link">⬅ Volver a la tienda</a>
    <a href="logout_cliente.php" class="link">Cerrar sesión</a>
</div>

</body>
</html>