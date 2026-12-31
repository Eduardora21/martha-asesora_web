<?php
ini_set('display_errors', '0');
ob_start();
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/ai.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    ob_clean();
    echo json_encode(['ok' => false, 'error' => 'Método no permitido.']);
    exit;
}

if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
    ob_clean();
    echo json_encode(['ok' => false, 'error' => 'Sube una imagen válida primero.']);
    exit;
}

$apiKey = defined('GEMINI_API_KEY') ? trim(GEMINI_API_KEY) : '';
if ($apiKey === '') {
    ob_clean();
    echo json_encode(['ok' => false, 'error' => 'Falta GEMINI_API_KEY en config/ai.php.']);
    exit;
}

$tmpPath = $_FILES['imagen']['tmp_name'];
$mimeType = mime_content_type($tmpPath) ?: $_FILES['imagen']['type'];
$permitidos = ['image/jpeg', 'image/png', 'image/webp'];

if (!in_array($mimeType, $permitidos, true)) {
    ob_clean();
    echo json_encode(['ok' => false, 'error' => 'Formato no soportado. Usa JPG, PNG o WEBP.']);
    exit;
}

$base64 = base64_encode(file_get_contents($tmpPath));

$prompt = "Analiza esta imagen promocional de una propiedad inmobiliaria y extrae toda la información visible.\n"
    . "Responde ÚNICAMENTE con un objeto JSON válido (sin texto adicional ni bloques markdown) con exactamente estas llaves:\n"
    . "{\n"
    . '  "titulo": "Título comercial corto y atractivo",' . "\n"
    . '  "tipo_propiedad": "Casa" | "Terreno" | "Comercial",' . "\n"
    . '  "operacion": "Venta" | "Alquiler",' . "\n"
    . '  "ubicacion": "Ubicación exacta que aparezca en la imagen o vacío si no aparece",' . "\n"
    . '  "precio": 0,' . "\n"
    . '  "moneda": "US$" | "C$",' . "\n"
    . '  "area_terreno": "ej. 3,188 vr² o vacío",' . "\n"
    . '  "area_construccion": "ej. 180 m² o vacío",' . "\n"
    . '  "habitaciones": 0,' . "\n"
    . '  "banos": 0,' . "\n"
    . '  "resumen": "Una oración breve resumiendo lo más atractivo de la propiedad",' . "\n"
    . '  "descripcion": "Descripción profesional de 2 a 3 líneas incluyendo servicios básicos, accesos o detalles visibles."' . "\n"
    . "}";

$payload = [
    'contents' => [
        [
            'role' => 'user',
            'parts' => [
                ['text' => $prompt],
                [
                    'inline_data' => [
                        'mime_type' => $mimeType,
                        'data' => $base64
                    ]
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.2,
        'maxOutputTokens' => 500
    ]
];

$modelos = [
    'gemini-3.5-flash-lite',
    'gemini-3.8-flash'
];

$datosExtraidos = null;
$ultimoError = '';

foreach ($modelos as $modelo) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=" . urlencode($apiKey);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 25,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        $ultimoError = 'Error de cURL: ' . $curlError;
        continue;
    }

    $data = json_decode($response, true);
    $texto = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

    if ($httpCode === 200 && $texto !== '') {
        $limpio = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($texto));
        $json = json_decode($limpio, true);

        if (is_array($json)) {
            $datosExtraidos = $json;
            break;
        }
        $ultimoError = 'La IA no devolvió JSON válido.';
    } else {
        $ultimoError = $data['error']['message'] ?? "Error HTTP {$httpCode} ({$modelo})";
    }
}

ob_clean();
if ($datosExtraidos) {
    echo json_encode(['ok' => true, 'datos' => $datosExtraidos]);
} else {
    error_log("Error IA Imagen (Martha Cecilia): " . $ultimoError);
    echo json_encode([
        'ok' => false,
        'error' => 'No se pudo analizar la imagen en este momento.',
        'debug' => $ultimoError
    ]);
}