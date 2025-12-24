<?php
session_start();
include("conexion.php");

$email = $_POST['email'];

$sql = "SELECT * FROM Clientes WHERE email = ?";
$stmt = sqlsrv_query($conn, $sql, [$email]);

$cliente = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($cliente) {
    $_SESSION['idCliente'] = $cliente['idCliente'];
    $_SESSION['nombres'] = $cliente['nombres'];

    header("Location: tienda.php");
} else {
    echo "❌ Cliente no registrado";
}
?>
