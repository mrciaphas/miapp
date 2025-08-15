<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Iniciar Sesión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #1d91c8;
      font-family: Arial, sans-serif;
      padding-top: 70px;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      background-color: #083c5d;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    header h1 {
      font-size: 20px;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #00d4ff;
    }

    .container {
      background-color: #f4f7f8;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      width: 90%;
      max-width: 800px;
      display: flex;
      overflow: hidden;
      margin: auto;
      margin-top: 30px;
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

    .g-recaptcha {
      margin: 20px 0;
    }

    p {
      text-align: center;
      margin-top: 20px;
    }

    @media (max-width: 700px) {
      .container {
        flex-direction: column;
        margin-top: 20px;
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
        padding: 10px;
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
        <p>Inicia sesión para continuar</p>
      </div>
    </div>

    <div class="form-content">
      <h2>Iniciar Sesión</h2>
      <form action="login.php" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required />

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required />

        <div class="g-recaptcha" data-sitekey="6LeqLIsrAAAAAPDR3z4jR2djhDr-vevD4ECpquT1"></div>

        <button type="submit">Iniciar Sesión</button>
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
      </form>
    </div>
  </div>

</body>
</html>
