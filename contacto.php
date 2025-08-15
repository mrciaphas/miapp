<?php
include 'verificar_sesion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mensajeEnviado = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $mensaje = $_POST['mensaje'];

    $mail = new PHPMailer(true);

    try {
        // Configuración SMTP para Gmail con contraseña de aplicación
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'antonioheredia2002@gmail.com';  // Tu correo Gmail
        $mail->Password = 'czwjhkrfjcmxmxzm';             // Tu contraseña de aplicación (sin espacios)
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Emisor y destinatario
        $mail->setFrom('antonioheredia2002@gmail.com', $nombre);   // Remitente: tu correo con nombre del usuario
        $mail->addReplyTo($correo, $nombre);                       // Responder a quien envía el formulario
        $mail->addAddress('antonioheredia2002@gmail.com', 'Administrador'); // Destinatario: tú mismo

        // Contenido del mensaje
        $mail->isHTML(true);
        $mail->Subject = 'Mensaje de contacto del Proyecto Dron';
        $mail->Body = "<strong>Nombre:</strong> " . htmlspecialchars($nombre) . "<br>" .
                      "<strong>Correo:</strong> " . htmlspecialchars($correo) . "<br>" .
                      "<strong>Mensaje:</strong><br>" . nl2br(htmlspecialchars($mensaje));

        $mail->send();
        $mensajeEnviado = "✅ El mensaje ha sido enviado correctamente.";
    } catch (Exception $e) {
        $mensajeEnviado = "❌ Error al enviar el mensaje: {$mail->ErrorInfo}";
    }
}
?>

<?php if (!$usuario): ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Acceso Requerido</title>
  <style>
    body {
      background-color: #ffcccc;
      color: #900;
      font-family: Arial, sans-serif;
      display: flex;
      height: 100vh;
      justify-content: center;
      align-items: center;
      margin: 0;
    }
    .mensaje-login {
      background: white;
      padding: 30px 50px;
      border-radius: 10px;
      box-shadow: 0 0 10px #900;
      font-size: 1.2rem;
      text-align: center;
    }
    .mensaje-login a {
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }
    .mensaje-login a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="mensaje-login">
    ⚠️ Por favor, <a href="inicio.php">inicie sesión</a> o <a href="registro.php">registre una cuenta</a> para acceder al contenido.
  </div>
</body>
</html>

<?php else: ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Formulario de Contacto</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #4facfe, #00f2fe);
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    header {
      width: 100%;
      background-color: #0077b6;
      padding: 20px;
      color: white;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
    }
    nav {
      background: #0096c7;
      width: 100%;
      padding: 10px 0;
      text-align: center;
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      font-size: 1rem;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .contact-form {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: 40px 0;
      flex-grow: 1;
    }
    .contact-form h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .contact-form label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }
    .contact-form textarea {
      resize: vertical;
      height: 120px;
    }
    .contact-form button {
      width: 100%;
      padding: 12px;
      background-color: #4facfe;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      color: white;
      cursor: pointer;
      transition: background 0.3s;
    }
    .contact-form button:hover {
      background-color: #00c3ff;
    }
    .mensaje-resultado {
      text-align: center;
      color: green;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <header>Proyecto Dron de Reconocimiento</header>

  <nav>
    <a href="principal.php">Inicio</a>
    <a href="contacto.php">Contacto</a>
    <a href="Acerca.php">Acerca de</a>
     <a href="salir.php" onclick="return confirm('¿Deseas cerrar sesión?')">Cerrar sesión</a>
  </nav>

  <form class="contact-form" action="contacto.php" method="POST" aria-label="Formulario de contacto">
    <h2>Contáctanos</h2>

    <?php if (!empty($mensajeEnviado)): ?>
      <p class="mensaje-resultado"><?= htmlspecialchars($mensajeEnviado) ?></p>
    <?php endif; ?>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required />

    <label for="correo">Correo electrónico:</label>
    <input type="email" id="correo" name="correo" required />

    <label for="mensaje">Mensaje:</label>
    <textarea id="mensaje" name="mensaje" required></textarea>

    <button type="submit">Enviar mensaje</button>
  </form>

</body>
</html>

<?php endif; ?>


