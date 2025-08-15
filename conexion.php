<?php
$host = "localhost";
$user = "Antonio";
$pass = "24110422";
$db = "Dron";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
