<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombres = $_POST['nombres'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];


    $query = "INSERT INTO Clientes (nombres, telefono, email) VALUES (?, ?, ?)";
    $params = array($nombres, $telefono, $email);
    $stmt = sqlsrv_query($conn, $query, $params);

    if($stmt === false){
        $mensaje = "❌ Error al registrar el cliente.";
    } else {
        $mensaje = "✅ Cliente registrado con éxito!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro Cliente - EcoMarket</title>
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Redirigir después de 2.5s a login -->
    <meta http-equiv="refresh" content="3.5;url=login_cliente.php">
</head>
<body>

<div class="container">
    <img src="img/logo.png" class="logo">

    <h2>Registro de Cliente</h2>
    <p><?= isset($mensaje) ? $mensaje : "Procesando información..." ?></p>
    <p>Serás redirigido al login en breve.</p>
</div>

</body>
</html>