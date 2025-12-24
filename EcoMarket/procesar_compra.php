<?php
session_start();
include("conexion.php");

$idCliente  = $_SESSION['idCliente'];
$idMaterial = $_POST['idMaterial'];
$cantidad   = $_POST['cantidad'];
$fecha      = date('Y-m-d');

// Obtener precio del material
$sqlPrecio = "SELECT precioUnitario FROM Materiales WHERE idMaterial = ?";
$stmtPrecio = sqlsrv_query($conn, $sqlPrecio, [$idMaterial]);
$material = sqlsrv_fetch_array($stmtPrecio, SQLSRV_FETCH_ASSOC);

$precioUnitario = $material['precioUnitario'];
$total = $cantidad * $precioUnitario;

// 1️⃣ Registrar venta
$sqlVenta = "
INSERT INTO Ventas (idCliente, fechaVenta, total)
VALUES (?, ?, ?)
";
sqlsrv_query($conn, $sqlVenta, [$idCliente, $fecha, $total]);

// Obtener ID de la venta
$sqlIdVenta = "SELECT SCOPE_IDENTITY() AS idVenta";
$stmtId = sqlsrv_query($conn, $sqlIdVenta);
$idVenta = sqlsrv_fetch_array($stmtId, SQLSRV_FETCH_ASSOC)['idVenta'];

// 2️⃣ Detalle de venta
$sqlDetalle = "
INSERT INTO DetalleVentas (idVenta, idMaterial, cantidad, precio)
VALUES (?, ?, ?, ?)
";
sqlsrv_query($conn, $sqlDetalle, [$idVenta, $idMaterial, $cantidad, $precioUnitario]);

// 3️⃣ Registrar ingreso
$sqlIngreso = "
INSERT INTO Ingresos (idVenta, monto, fecha)
VALUES (?, ?, ?)
";
sqlsrv_query($conn, $sqlIngreso, [$idVenta, $total, $fecha]);

header("Location: compra_exitosa.php");
?>