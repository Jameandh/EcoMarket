<?php
session_start();
include("conexion.php");

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'ADMIN') {
    header("Location: login.php");
    exit;
}

// Consultas
$totalIngresos = sqlsrv_fetch_array(
    sqlsrv_query($conn, "SELECT SUM(monto) AS total FROM Ingresos"),
    SQLSRV_FETCH_ASSOC
)['total'] ?? 0;

$totalVentas = sqlsrv_fetch_array(
    sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM Ventas"),
    SQLSRV_FETCH_ASSOC
)['total'];

$totalClientes = sqlsrv_fetch_array(
    sqlsrv_query($conn, "SELECT COUNT(*) AS total FROM Clientes"),
    SQLSRV_FETCH_ASSOC
)['total'];

$impacto = sqlsrv_fetch_array(
    sqlsrv_query($conn, "
        SELECT SUM(d.cantidad * m.impactoAmbientalKg) AS impacto
        FROM DetalleVentas d
        JOIN Materiales m ON d.idMaterial = m.idMaterial
    "),
    SQLSRV_FETCH_ASSOC
)['impacto'] ?? 0;

$materialTop = sqlsrv_fetch_array(
    sqlsrv_query($conn, "
        SELECT TOP 1 m.nombre, SUM(d.cantidad) AS total
        FROM DetalleVentas d
        JOIN Materiales m ON d.idMaterial = m.idMaterial
        GROUP BY m.nombre
        ORDER BY total DESC
    "),
    SQLSRV_FETCH_ASSOC
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard - EcoMarket</title>
<style>
.card {
    display:inline-block;
    width:220px;
    padding:15px;
    margin:10px;
    border:1px solid #ccc;
    text-align:center;
}
</style>
</head>
<body>

<h2>📊 Dashboard EcoMarket</h2>

<div class="card">
    <h3>💰 Ingresos</h3>
    <p>S/ <?= number_format($totalIngresos,2) ?></p>
</div>

<div class="card">
    <h3>🛒 Ventas</h3>
    <p><?= $totalVentas ?></p>
</div>

<div class="card">
    <h3>👥 Clientes</h3>
    <p><?= $totalClientes ?></p>
</div>

<div class="card">
    <h3>🌱 Impacto Ambiental</h3>
    <p><?= number_format($impacto,2) ?> kg</p>
</div>

<div class="card">
    <h3>🏆 Material más vendido</h3>
    <p><?= $materialTop['nombre'] ?? 'Sin datos' ?></p>
</div>

<br><br>
<a href="logout.php">Cerrar sesión</a>

</body>
</html>