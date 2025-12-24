<?php
include("conexion.php");

$sql = "SELECT SUM(total) AS ingresoTotal FROM Ventas";
$stmt = sqlsrv_query($conn, $sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ingresos Totales - EcoMarket</title>
    <meta charset="UTF-8">
</head>
<body>

<h2>Ingresos Totales del Emprendimiento</h2>

<h3>
    💰 Total generado: 
    <strong>S/ <?= number_format($row['ingresoTotal'], 2) ?></strong>
</h3>

</body>
</html>
