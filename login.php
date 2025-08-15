<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php'; // Conexión a la BD

// Inicializar variables de control en sesión
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}
if (!isset($_SESSION['ultimo_intento'])) {
    $_SESSION['ultimo_intento'] = 0;
}

$tiempo_espera = 20; // segundos de espera después de X intentos
$max_intentos = 3;   // intentos antes de bloquear temporalmente

// Comprobar si está bloqueado
if ($_SESSION['intentos'] >= $max_intentos) {
    $tiempo_transcurrido = time() - $_SESSION['ultimo_intento'];
    if ($tiempo_transcurrido < $tiempo_espera) {
        $restante = $tiempo_espera - $tiempo_transcurrido;
        die("<script>alert('⏳ Debes esperar $restante segundos antes de intentar de nuevo.'); window.location.href='inicio.php';</script>");
    } else {
        // Reiniciar intentos después de cumplir el tiempo
        $_SESSION['intentos'] = 0;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_input = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    if (empty($usuario_input) || empty($password)) {
        echo "<script>alert('⚠️ Debes llenar todos los campos.'); window.location.href = 'inicio.php';</script>";
        exit;
    }

    // reCAPTCHA v2
    $secret_key = '6LeqLIsrAAAAAAPpoV_MNAR_VqsOX7tEkcPU3PVf';
    $verify_response = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$recaptcha_response&remoteip=" . $_SERVER['REMOTE_ADDR']
    );
    $response_data = json_decode($verify_response);

    if (!$response_data || !$response_data->success) {
        echo "<script>alert('⚠️ Por favor, completa el reCAPTCHA.'); window.location.href = 'inicio.php';</script>";
        exit;
    }

    // Buscar usuario
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    if (!$stmt) {
        die("❌ Error en la preparación de la consulta: " . $conn->error);
    }

    $stmt->bind_param("s", $usuario_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            // Login correcto
            $_SESSION['usuario'] = $usuario['usuario'];
            $_SESSION['correo'] = $usuario['correo'] ?? '';
            $_SESSION['autenticado'] = true;

            // Reiniciar intentos
            $_SESSION['intentos'] = 0;

            header("Location: principal.php");
            exit;
        } else {
            $_SESSION['intentos']++;
            $_SESSION['ultimo_intento'] = time();
            echo "<script>alert('❌ Contraseña incorrecta. Intento {$_SESSION['intentos']} de $max_intentos'); window.location.href = 'inicio.php';</script>";
        }
    } else {
        $_SESSION['intentos']++;
        $_SESSION['ultimo_intento'] = time();
        echo "<script>alert('❌ Usuario no registrado. Intento {$_SESSION['intentos']} de $max_intentos'); window.location.href = 'inicio.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: inicio.php");
    exit;
}
?>
