<?php
session_start();

if (!isset($_SESSION['test'])) {
    $_SESSION['test'] = 1;
    echo "Sesión creada y variable seteada.";
} else {
    echo "Sesión existe. Valor: " . $_SESSION['test'];
    $_SESSION['test']++;
}
?>
