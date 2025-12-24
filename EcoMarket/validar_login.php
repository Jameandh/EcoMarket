<?php
session_start();
include("conexion.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "
SELECT idUsuario, nombres, rol 
FROM Usuarios
WHERE email = ? AND password = ?
";

$stmt = sqlsrv_query($conn, $sql, [$email, $password]);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_has_rows($stmt)) {
    $usuario = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    $_SESSION['idUsuario'] = $usuario['idUsuario'];
    $_SESSION['nombres'] = $usuario['nombres'];
    $_SESSION['rol'] = $usuario['rol'];

    // Redirección según rol
    if ($usuario['rol'] == 'ADMIN') {
        header("Location: dashboard_admin.php");
    } else if ($usuario['rol'] == 'VENDEDOR') {
        header("Location: dashboard_vendedor.php");
    }

} else {
    echo "❌ Usuario o contraseña incorrectos";
}
?>
