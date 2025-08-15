<?php
session_start();
session_unset(); // Limpia variables de sesión
session_destroy(); // Elimina la sesión

echo "<script>alert('Sesión cerrada exitosamente.'); window.location.href = 'inicio.php';</script>";
exit;
?>
