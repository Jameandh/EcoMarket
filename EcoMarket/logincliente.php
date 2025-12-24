<!DOCTYPE html>
<html>
<head>
    <title>Login Cliente - EcoMarket</title>
    <meta charset="UTF-8">
</head>
<body>

<h2>Login Cliente</h2>

<form action="validar_cliente.php" method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Ingresar</button>
</form>

<p>¿No tienes cuenta? <a href="registro_cliente.php">Registrarse</a></p>

</body>
</html>
