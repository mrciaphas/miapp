<?php include 'verificar_sesion.php'; ?>

<?php if (!$usuario): ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Acerca de</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #c6f0ff, #e6faff);
      color: #333;
    }

    header {
      background-color: #0077b6;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      background: #0096c7;
      padding: 10px;
      text-align: center;
    }

    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .content {
      padding: 40px 20px;
      max-width: 1000px;
      margin: auto;
    }

    .section {
      margin-bottom: 40px;
    }

    h2 {
      color: #023e8a;
      margin-bottom: 10px;
    }

    p {
      font-size: 16px;
      line-height: 1.6;
    }

    .map-container {
      width: 100%;
      height: 400px;
      border: 2px solid #0096c7;
      border-radius: 8px;
      overflow: hidden;
      margin-top: 15px;
    }

    iframe {
      width: 100%;
      height: 100%;
      border: 0;
    }

    footer {
      text-align: center;
      padding: 20px;
      background-color: #caf0f8;
      color: #555;
      margin-top: 20px;
    }

    @media (max-width: 768px) {
      .content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Acerca de Nuestra Empresa</h1>
    <p>Proyecto: Dron de Reconocimiento Autónomo</p>
  </header>

  <nav>
    <a href="principal.php">Inicio</a>
    <a href="contacto.php">Contacto</a>
    <a href="acerca.php">Acerca de</a>
    <a href="salir.php" onclick="return confirm('¿Deseas cerrar sesión?')">Cerrar sesión</a>
  </nav>

  <div class="content">
    <div class="section">
      <h2>Misión</h2>
      <p>
        Desarrollar soluciones tecnológicas mediante drones autónomos que permitan la supervisión y monitoreo de zonas de difícil acceso, aportando herramientas para la seguridad, la protección civil y la investigación ambiental.
      </p>
    </div>

    <div class="section">
      <h2>Visión</h2>
      <p>
        Ser líderes en innovación tecnológica en el campo de la vigilancia aérea autónoma, ofreciendo productos confiables, accesibles y sustentables que impacten positivamente a comunidades vulnerables o en riesgo.
      </p>
    </div>

    <div class="section">
      <h2>Ubicación de la Empresa</h2>
      <p>Nuestra sede principal se encuentra en la Ciudad de México.</p>

      <div class="map-container">
        <!-- Mapa embebido con marcador en Ciudad de México -->
        <iframe
          src="https://www.google.com/maps?q=19.391003,-99.16877&hl=es;z=15&output=embed"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>

      <br>
      <h2>Tel: 656-789-74-69</h2>
      <br>
      <h2>Correo: antonioheredia2002@gmail.com</h2>
    </div>
  </div>

  <footer>
    &copy; 2025 Proyecto Dron de Reconocimiento. Todos los derechos reservados.
  </footer>

</body>
</html>

<?php endif; ?>
