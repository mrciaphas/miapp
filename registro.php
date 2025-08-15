<?php
session_start();

// Configuración conexión MySQL (ajusta a tus datos)
$host = 'localhost';
$dbname = 'Dron';
$user = 'Antonio';
$pass = '24110422';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error conexión a base de datos: " . $e->getMessage());
}

$error = '';
$success = '';

// Procesar formulario al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$username || !$email || !$password || !$confirm_password) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Correo electrónico no válido.";
    } elseif ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar si usuario o correo ya existen
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = :usuario OR correo = :correo");
        $stmt->execute(['usuario' => $username, 'correo' => $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $error = "El nombre de usuario o correo ya están registrados.";
        } else {
            // Hashear contraseña
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insertar usuario
            $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, correo, password) VALUES (:usuario, :correo, :password)");
            $stmt->execute([
                'usuario' => $username,
                'correo' => $email,
                'password' => $password_hash,
            ]);

            $success = "Registro exitoso. Puedes iniciar sesión.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registro de Usuario</title>
  <style>
    body {
      background-color: #1d91c8;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #083c5d;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      flex-wrap: wrap;
    }
    header h1 {
      margin: 0;
      font-size: 1.5em;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 10px;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .container {
      background-color: #f4f7f8;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      width: 90%;
      max-width: 800px;
      display: flex;
      overflow: hidden;
      margin: 40px auto;
    }
    .form-image {
      flex: 1;
      background: linear-gradient(-45deg, #1d91c8, #0a4f7d, #083c5d, #aabbc3);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2rem;
      text-align: center;
      padding: 20px;
      border-radius: 0 10px 10px 0;
    }
    @keyframes gradientBG {
      0% {background-position:0% 50%}
      50% {background-position:100% 50%}
      100% {background-position:0% 50%}
    }
    .form-content {
      flex: 1;
      padding: 40px 30px;
    }
    .form-content h2 {
      color: #083c5d;
      margin-bottom: 25px;
      text-align: center;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #0a4f7d;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #083c5d;
    }
    .message {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }
    .error {
      color: red;
    }
    .success {
      color: green;
    }
    @media (max-width: 700px) {
      .container {
        flex-direction: column;
      }
      .form-image {
        height: 200px;
        border-radius: 10px 10px 0 0;
        font-size: 1.5rem;
        padding: 10px;
      }
      header {
        flex-direction: column;
        text-align: center;
      }
      nav {
        margin-top: 10px;
      }
      nav a {
        display: inline-block;
        margin: 5px 10px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Dron de Reconocimiento</h1>
    <nav>
      <a href="inicio.php">Inicio</a>
      <a href="registro.php">Registro</a>
      <a href="contacto.php">Contacto</a>
      <a href="Acerca.php">Acerca de</a>
      <a href="principal.php">Página Principal</a>
    </nav>
  </header>

  <div class="container">
    <div class="form-image">
      <div>
        <h1>Bienvenido</h1>
        <p>Regístrate para acceder</p>
      </div>
    </div>

    <div class="form-content">
      <h2>Registro de Usuario</h2>

      <?php if ($error): ?>
        <p class="message error"><?=htmlspecialchars($error)?></p>
      <?php elseif ($success): ?>
        <p class="message success"><?=htmlspecialchars($success)?></p>
      <?php endif; ?>

      <form action="registro.php" method="POST" autocomplete="off">
        <label for="username">Nombre de Usuario:</label>
        <input type="text" id="username" name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>" />

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>" />

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required />

        <label for="confirm_password">Confirmar Contraseña:</label>
        <input type="password" id="confirm_password" name="confirm_password" required />

        <button type="submit">Registrarse</button>
      </form>
    </div>
  </div>

</body>
</html>
