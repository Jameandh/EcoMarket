<?php
include("conexion.php");

$idCliente  = $_POST['idCliente'];
$idMaterial = $_POST['idMaterial'];
$cantidad   = $_POST['cantidad'];
$fecha      = date('Y-m-d');

// Obtener precio del material
$sqlPrecio = "SELECT precioUnitario FROM Materiales WHERE idMaterial = ?";
$stmtPrecio = sqlsrv_query($conn, $sqlPrecio, [$idMaterial]);
$mat = sqlsrv_fetch_array($stmtPrecio, SQLSRV_FETCH_ASSOC);

$precioUnitario = $mat['precioUnitario'];
$total = $precioUnitario * $cantidad;

// Insertar venta
$sqlVenta = "
INSERT INTO Ventas (idCliente, fechaVenta, total)
OUTPUT INSERTED.idVenta
VALUES (?, ?, ?)
";
$stmtVenta = sqlsrv_query($conn, $sqlVenta, [$idCliente, $fecha, $total]);
$venta = sqlsrv_fetch_array($stmtVenta, SQLSRV_FETCH_ASSOC);
$idVenta = $venta['idVenta'];

// Insertar detalle
$sqlDetalle = "
INSERT INTO DetalleVentas (idVenta, idMaterial, cantidad, precio)
VALUES (?, ?, ?, ?)
";
sqlsrv_query($conn, $sqlDetalle, [$idVenta, $idMaterial, $cantidad, $precioUnitario]);

// Registrar ingreso
$sqlIngreso = "
INSERT INTO Ingresos (idVenta, monto, fecha)
VALUES (?, ?, ?)
";
sqlsrv_query($conn, $sqlIngreso, [$idVenta, $total, $fecha]);

echo "✅ Venta e ingreso registrados correctamente";
?>
