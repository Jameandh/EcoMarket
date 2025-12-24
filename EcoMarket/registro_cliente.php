<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <img src="img/logo.png" class="logo">

    <h2>Registro de Cliente</h2>

    <form action="guardar_cliente.php" method="POST">
        <input type="text" name="nombres" placeholder="Nombres" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Registrarme</button>
    </form>
</div>

</body>
</html>