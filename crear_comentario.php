<?php
include 'conexion.php';

$texto = $_POST['texto'];
$id_platillo = $_POST['id_platillo'];
$id_usuario = $_POST['id_usuario'];
$carrera_usuario = $_POST['carrera_usuario'];

$sql = "INSERT INTO comentario (texto, id_platillo, id_usuario, carrera_usuario)
        VALUES ('$texto', '$id_platillo', '$id_usuario', '$carrera_usuario')";

if ($conn->query($sql) === TRUE) {
  echo "Comentario agregado correctamente.";
} else {
  echo "Error: " . $conn->error;
}
$conn->close();
?>
