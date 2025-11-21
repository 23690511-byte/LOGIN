<?php
include 'conexion.php';

$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conexion->query($sql)) {
    header("Location: usuarios.php");
} else {
    echo "Error al eliminar: " . $conexion->error;
}

$conexion->close();
?>
