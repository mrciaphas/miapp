<?php
session_start();

$tiempoInactividad = 90; 


if (!isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit();
}


if (isset($_SESSION['ultima_actividad'])) {
    $tiempoTranscurrido = time() - $_SESSION['ultima_actividad'];
    if ($tiempoTranscurrido > $tiempoInactividad) {
        session_unset();
        session_destroy();
        header("Location: inicio.php?mensaje=tiempo_expirado");
        exit();
    }
}

// Actualizar última actividad
$_SESSION['ultima_actividad'] = time();

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel de Usuario - Proyecto Dron</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="chatbot.css" />
  <style>
    body {
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(to right, #4facfe, #00f2fe);
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    header {
      background-color: #0077b6;
      padding: 20px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 3px solid #00c4ff;
    }
    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }
    .usuario {
      font-size: 1rem;
      color: #fff;
    }
    nav {
      background-color: #0096c7;
      padding: 15px;
      text-align: center;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      font-size: 1rem;
    }
    nav a:hover {
      text-decoration: underline;
    }
    main {
      flex: 1;
      max-width: 800px;
      margin: 40px auto;
      padding: 0 20px;
    }
    section {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    h2 {
      color: #0077b6;
      margin-bottom: 15px;
    }
    ul {
      padding-left: 20px;
    }
    .weather {
      text-align: center;
    }
    #clima img {
      width: 60px;
      height: 60px;
    }
    footer {
      text-align: center;
      padding: 20px;
      background-color: #023e8a;
      color: #ccc;
      margin-top: auto;
    }
    .loading {
      font-style: italic;
      color: #555;
    }
  </style>
</head>
<body>

<header>
  <h1>Dron Autónomo</h1>
  <div class="usuario">Bienvenido, <?php echo htmlspecialchars($usuario); ?></div>
</header>

<nav>
  <a href="principal.php">Inicio</a>
  <a href="contacto.php">Contacto</a>
  <a href="Acerca.php">Acerca</a>
  <a href="salir.php" onclick="return confirm('¿Deseas cerrar sesión?')">Cerrar sesión</a>
</nav>

<main>
  <section>
    <h2>Resumen del Proyecto</h2>
    <p>Este sistema utiliza un dron con sensores para recolectar datos de zonas remotas.</p>
  </section>

  <section>
    <h2>Funciones del Dron</h2>
    <ul>
      <li>Navegación autónoma</li>
      <li>Monitoreo ambiental</li>
      <li>Reconocimiento de imágenes</li>
      <li>Transmisión en tiempo real</li>
    </ul>
  </section>

  <section class="weather">
    <h2>Clima actual</h2>
    <p class="loading">Cargando clima de Ciudad Juárez...</p>
    <div id="clima"></div>
  </section>
</main>

<footer>
  &copy; <?php echo date('Y'); ?> Proyecto Integrador - Dron Inteligente
</footer>

<script>
  const API_KEY = "f39d15081a504f8aa36200919252107";

  function mostrarClima(data) {
    const climaDiv = document.getElementById("clima");
    const loadingText = document.querySelector(".loading");
    if (loadingText) loadingText.style.display = "none";

    if (data && data.current) {
      climaDiv.innerHTML = `
        <p><strong>${data.location.name}, ${data.location.region}</strong></p>
        <p style="font-size: 2rem; margin: 5px 0;">
          ${data.current.temp_c} °C - ${data.current.condition.text}
        </p>
        <img src="https:${data.current.condition.icon}" alt="icono clima" />
      `;
    } else {
      climaDiv.innerHTML = "<p>No se pudo cargar el clima.</p>";
    }
  }

  function obtenerClima(query) {
    fetch(`https://api.weatherapi.com/v1/current.json?key=${API_KEY}&q=${encodeURIComponent(query)}&lang=es`)
      .then(res => {
        if (!res.ok) throw new Error("Error en la respuesta de la API");
        return res.json();
      })
      .then(mostrarClima)
      .catch(() => {
        const loadingText = document.querySelector(".loading");
        if (loadingText) loadingText.textContent = "No se pudo obtener el clima.";
      });
  }

  obtenerClima("Ciudad Juárez, Chihuahua, Mexico");
</script>

<script src="chatbot.js"></script>
</body>
</html>
