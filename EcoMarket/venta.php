<?php
include("conexion.php");

// Clientes
$sqlClientes = "SELECT idCliente, nombres FROM Clientes";
$clientes = sqlsrv_query($conn, $sqlClientes);

// Materiales
$sqlMateriales = "
SELECT 
    idMaterial,
    nombre,
    precioUnitario,
    unidad
FROM Materiales
";
$materiales = sqlsrv_query($conn, $sqlMateriales);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta - EcoMarket</title>
</head>
<body>

<h2>Registrar Venta</h2>

<form action="guardar_venta.php" method="POST">

    <label>Cliente:</label><br>
    <select name="idCliente" required>
        <option value="">Seleccione</option>
        <?php while ($c = sqlsrv_fetch_array($clientes, SQLSRV_FETCH_ASSOC)) { ?>
            <option value="<?= $c['idCliente'] ?>">
                <?= $c['nombres'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Material:</label><br>
    <select name="idMaterial" required>
        <option value="">Seleccione</option>
        <?php while ($m = sqlsrv_fetch_array($materiales, SQLSRV_FETCH_ASSOC)) { ?>
            <option value="<?= $m['idMaterial'] ?>">
                <?= $m['nombre'] ?> (<?= $m['unidad'] ?>) - S/ <?= $m['precioUnitario'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" step="0.01" required>
    <br><br>

    <button type="submit">Registrar Venta</button>

</form>

</body>
</html>
