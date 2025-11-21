<?php
include 'conexion.php';

$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id=$id";
$result = $conexion->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar usuario</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2>Editar usuario</h2>

    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        Usuario:
        <input class="form-control" type="text" name="nombre_usuario" value="<?= $row['nombre_usuario'] ?>"><br>

        Email:
        <input class="form-control" type="email" name="email" value="<?= $row['email'] ?>"><br>

        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a class="btn btn-default" href="usuarios.php">Cancelar</a>
    </form>

</div>

</body>
</html>
