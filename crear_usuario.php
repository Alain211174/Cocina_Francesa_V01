<?php
include 'conexion.php';

$nombre = $_POST['nombre_usuario'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
$carrera = $_POST['carrera'];
$email = $_POST['email'];

$sql = "INSERT INTO usuario (nombre_usuario, contrasena_hash, carrera, email)
        VALUES ('$nombre', '$contrasena', '$carrera', '$email')";

if ($conn->query($sql) === TRUE) {
  echo "Usuario registrado correctamente.";
} else {
  echo "Error: " . $conn->error;
}
$conn->close();
?>
