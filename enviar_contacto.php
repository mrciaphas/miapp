<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars(trim($_POST["nombre"] ?? ''));
    $correo = filter_var(trim($_POST["correo"] ?? ''), FILTER_VALIDATE_EMAIL);
    $mensaje = htmlspecialchars(trim($_POST["mensaje"] ?? ''));

    if ($nombre && $correo && $mensaje) {
        $para = "tucorreo@ejemplo.com"; // <- CAMBIA esto a tu correo real
        $asunto = "Mensaje de contacto de $nombre";
        $cabeceras = "From: $correo\r\n";
        $cabeceras .= "Reply-To: $correo\r\n";
        $cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $contenido = "Nombre: $nombre\n";
        $contenido .= "Correo: $correo\n\n";
        $contenido .= "Mensaje:\n$mensaje\n";

        if (mail($para, $asunto, $contenido, $cabeceras)) {
            echo "<script>alert('✅ Mensaje enviado correctamente.'); window.location.href='contacto.php';</script>";
        } else {
            echo "<script>alert('❌ Error al enviar el correo. El servidor no permitió el envío.'); window.location.href='contacto.php';</script>";
        }
    } else {
        echo "<script>alert('❗ Completa todos los campos correctamente.'); window.location.href='contacto.php';</script>";
    }
} else {
    header("Location: contacto.php");
    exit();
}
