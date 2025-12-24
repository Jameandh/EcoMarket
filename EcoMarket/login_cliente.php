<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Cliente</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <img src="img/logo.png" class="logo">

    <h2>Ingreso de Cliente</h2>

    <form action="validar_cliente.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Ingresar</button>
    </form>

    <a href="registro_cliente.php" class="link">Registrarse</a>
</div>

</body>
</html>