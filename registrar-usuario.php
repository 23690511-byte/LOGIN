<?php
include 'conexion.php';

$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO usuarios (nombre_usuario, email, password)
        VALUES ('$username', '$email', '$password')";

if ($conexion->query($sql) === TRUE) {
    echo "Usuario registrado correctamente<br>";
    echo "<a href='login.html'>Iniciar sesión</a>";
} else {
    echo "Error al registrar: " . $conexion->error;
}

$conexion->close();
?>
