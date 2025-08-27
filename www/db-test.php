<?php
$servername = "db";      // nombre del servicio en docker-compose
$username   = "appuser";
$password   = "User@123";
$database   = "appdb";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión exitosa a MySQL desde PHP!";
$conn->close();
