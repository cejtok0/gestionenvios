<?php
$host = "mysql-repoclase.alwaysdata.net";
$user = "repoclase";
$pass = "clase1234";
$db = "repoclase_envios";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
