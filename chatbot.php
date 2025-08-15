<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';
use Dotenv\Dotenv;

header('Content-Type: application/json');

function consultarGeminiDrones($mensajeUsuario) {
    // Cargar variables de entorno
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    // CORRECTO: obtener la clave por su nombre (no usar la clave directamente como índice)
    $apiKey = $_ENV['GEMINI_API_KEY'] ?? '';

    // Prompt inicial especializado en drones
    $promptInicial = "Eres un asistente experto en drones, especializado en todos los aspectos relacionados con estos dispositivos.
    Puedes responder preguntas sobre sus componentes, tipos, marcas, tecnologías de vuelo, cámaras, sensores, baterías, 
    motores, controladores, software de control, mantenimiento, regulaciones y tendencias en la industria de drones.
    Si la pregunta no está relacionada con drones, responde cortésmente que solo puedes proporcionar información sobre drones.";

    // Construir payload
    $payload = [
        "contents" => [
            [
                "role" => "user",
                "parts" => [
                    ["text" => $promptInicial]
                ]
            ],
            [
                "role" => "user",
                "parts" => [
                    ["text" => $mensajeUsuario]
                ]
            ]
        ]
    ];

    // Configurar cURL
    $ch = curl_init();

    // CORREGIDO: La URL con la clave sin llaves {}
    curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-thinking-exp-01-21:generateContent?key={$apiKey}");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    // Ejecutar solicitud
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        return ["error" => curl_error($ch)];
    }
    curl_close($ch);

    return json_decode($response, true);
}

// Leer input JSON con mensaje del usuario
$input = json_decode(file_get_contents("php://input"), true);
$mensaje = $input['message'] ?? '';

// Ejecutar función y devolver resultado en JSON
echo json_encode(consultarGeminiDrones($mensaje));
