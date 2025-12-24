<?php
include("conexion.php");

$sql = "SELECT * FROM Materiales";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>EcoMarket - Materiales</title>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Materiales reciclables</h2>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Material</th>
            <th>Precio (S/)</th>
            <th>Impacto Ambiental</th>
        </tr>

        <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $row['idMaterial'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['precioUnitario'] ?></td>
            <td><?= $row['unidad'] ?></td>
            <td><?= $row['impactoAmbientalKg'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

