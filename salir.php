<?php
session_start();         // Inicia la sesión

session_unset();         // Limpia todas las variables de sesión
session_destroy();       // Destruye la sesión

// Opcionalmente borrar la cookie de sesión (mejora seguridad)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirige a la página de inicio de sesión
header("Location: inicio.php");
exit();
?>
