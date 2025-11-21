<?php
include 'conexion.php';

$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);

$id = $_POST['id'];
$usuario = $_POST['nombre_usuario'];
$email = $_POST['email'];

$sql = "UPDATE usuarios SET nombre_usuario='$usuario', email='$email' WHERE id=$id";

if ($conexion->query($sql)) {
    header("Location: usuarios.php");
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>
