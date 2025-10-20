<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cocina_francesa";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

if (isset($_GET['action'])) {
  if ($_GET['action'] === 'platillos') {
    $result = $conn->query("SELECT id_platillo, nombre FROM platillo");
    $data = [];
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    echo json_encode($data);
  }

  if ($_GET['action'] === 'usuarios') {
    $result = $conn->query("SELECT id_usuario, nombre_usuario, carrera FROM usuario");
    $data = [];
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    echo json_encode($data);
  }
}
?>
