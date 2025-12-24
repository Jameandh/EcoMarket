<?php
include("conexion.php");

// Ingresos diarios
$sqlDiario = "
SELECT 
    CONVERT(date, fecha) AS fecha,
    SUM(monto) AS total
FROM Ingresos
GROUP BY CONVERT(date, fecha)
ORDER BY fecha DESC
";
$diarios = sqlsrv_query($conn, $sqlDiario);

// Ingresos mensuales
$sqlMensual = "
SELECT 
    YEAR(fecha) AS anio,
    MONTH(fecha) AS mes,
    SUM(monto) AS total
FROM Ingresos
GROUP BY YEAR(fecha), MONTH(fecha)
ORDER BY anio DESC, mes DESC
";
$mensuales = sqlsrv_query($conn, $sqlMensual);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Ingresos - EcoMarket</title>
    <meta charset="UTF-8">
</head>
<body>

<h2>📊 Reporte de Ingresos</h2>

<h3>Ingresos Diarios</h3>
<table border="1">
<tr>
    <th>Fecha</th>
    <th>Total (S/)</th>
</tr>
<?php while ($d = sqlsrv_fetch_array($diarios, SQLSRV_FETCH_ASSOC)) { ?>
<tr>
    <td><?= $d['fecha']->format('Y-m-d') ?></td>
    <td><?= $d['total'] ?></td>
</tr>
<?php } ?>
</table>

<br>

<h3>Ingresos Mensuales</h3>
<table border="1">
<tr>
    <th>Año</th>
    <th>Mes</th>
    <th>Total (S/)</th>
</tr>
<?php while ($m = sqlsrv_fetch_array($mensuales, SQLSRV_FETCH_ASSOC)) { ?>
<tr>
    <td><?= $m['anio'] ?></td>
    <td><?= $m['mes'] ?></td>
    <td><?= $m['total'] ?></td>
</tr>
<?php } ?>
</table>

</body>
</html>
