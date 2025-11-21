<?php
include 'conexion.php';

$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$sql = "SELECT id, nombre_usuario, email FROM usuarios";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios registrados</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2>Usuarios Registrados</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nombre_usuario'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><a class="btn btn-warning" href="editar.php?id=<?= $row['id'] ?>">Editar</a></td>
                <td><a class="btn btn-danger" href="eliminar.php?id=<?= $row['id'] ?>">Eliminar</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a class="btn btn-default" href="index.html">Regresar</a>

</div>

</body>
</html>

<?php
$conexion->close();
?>
