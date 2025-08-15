<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    // Usuario NO está logueado, redirigir a inicio.php o login
    header("Location: inicio.php");
    exit;
} else {
    // Usuario está logueado, guardar usuario para uso en la página
    $usuario = $_SESSION['usuario'];
}
?>
