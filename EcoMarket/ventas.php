<?php
include("conexion.php");

$sql = "
SELECT 
    v.idVenta,
    c.nombres AS cliente,
    v.fechaVenta,
    m.nombre AS material,
    d.cantidad,
    d.precio,
    (d.cantidad * d.precio) AS subtotal
FROM Ventas v
INNER JOIN Clientes c ON v.idCliente = c.idCliente
INNER JOIN DetalleVentas d ON v.idVenta = d.idVenta
INNER JOIN Materiales m ON d.idMaterial = m.idMaterial
ORDER BY v.idVenta DESC
";

$stmt = sqlsrv_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Ventas - EcoMarket</title>
    <meta charset="UTF-8">
</head>
<body>

<h2>Reporte de Ventas</h2>

<table border="1">
    <tr>
        <th>ID Venta</th>
        <th>Cliente</th>
        <th>Fecha</th>
        <th>Material</th>
        <th>Cantidad</th>
        <th>Precio Unit.</th>
        <th>Subtotal</th>
    </tr>

<?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { ?>
    <tr>
        <td><?= $row['idVenta'] ?></td>
        <td><?= $row['cliente'] ?></td>
        <td><?= $row['fechaVenta']->format('Y-m-d') ?></td>
        <td><?= $row['material'] ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td>S/ <?= $row['precio'] ?></td>
        <td>S/ <?= $row['subtotal'] ?></td>
    </tr>
<?php } ?>

</table>

</body>
</html>
