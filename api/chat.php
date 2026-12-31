<?php
ini_set('display_errors', '0');
ob_start();
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    ob_clean();
    echo json_encode(['ok' => false, 'respuesta' => 'Método no permitido.']);
    exit;
}

require_once __DIR__ . '/../config/db.php';
if (file_exists(__DIR__ . '/../config/ai.php')) {
    require_once __DIR__ . '/../config/ai.php';
}

$input = json_decode(file_get_contents('php://input'), true);
$mensaje = trim($input['mensaje'] ?? '');

if ($mensaje === '') {
    ob_clean();
    echo json_encode(['ok' => false, 'respuesta' => 'Por favor escribe una consulta.']);
    exit;
}

$apiKey = defined('GEMINI_API_KEY') ? trim(GEMINI_API_KEY) : '';
if ($apiKey === '') {
    ob_clean();
    echo json_encode(['ok' => false, 'respuesta' => 'Falta GEMINI_API_KEY en config/ai.php']);
    exit;
}

// 1. Catálogo real disponible desde MySQL
$propiedades = $pdo->query("
    SELECT titulo, tipo_propiedad, operacion, ubicacion, precio, moneda,
           area_construccion, area_terreno, habitaciones, banos, forma_pago
    FROM propiedades
    WHERE estado = 'Disponible'
    ORDER BY destacada DESC, creado_en DESC
")->fetchAll();

$catalogoTexto = "";
foreach ($propiedades as $p) {
    $precioFmt = $p['moneda'] . ' ' . number_format((float)$p['precio'], 0);
    $detalles = [];
    if (!empty($p['area_construccion'])) $detalles[] = "Construcción: {$p['area_construccion']}";
    if (!empty($p['area_terreno'])) $detalles[] = "Terreno: {$p['area_terreno']}";
    if (!empty($p['habitaciones'])) $detalles[] = "{$p['habitaciones']} hab.";
    if (!empty($p['banos'])) $detalles[] = "{$p['banos']} baños";
    $extras = implode(', ', $detalles);

    $catalogoTexto .= "- {$p['titulo']} | {$p['tipo_propiedad']} en {$p['operacion']} | Ubicación: {$p['ubicacion']} | Precio: {$precioFmt}" .
                      ($extras ? " | {$extras}" : "") .
                      (!empty($p['forma_pago']) ? " | Pago: {$p['forma_pago']}" : "") .
                      "\n";
}

$prompt = "Eres el asistente virtual oficial de Martha Cecilia, Asesora Inmobiliaria en Nicaragua (Carnet No. 0005-2023-A-6), asociada a SOVINIC Bienes Raíces. "
        . "Responde de forma amable, clara y breve (máximo 3 a 4 líneas) en español usando ÚNICAMENTE este catálogo disponible. "
        . "No inventes datos. Si quieren visitar o negociar, invítalos a escribir al WhatsApp 8985-5100 o llamar al Claro 8634-0669.\n\n"
        . "CATÁLOGO DISPONIBLE:\n{$catalogoTexto}\n"
        . "CONSULTA DEL CLIENTE: {$mensaje}";

$payload = [
    'contents' => [
        [
            'role' => 'user',
            'parts' => [
                ['text' => $prompt]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.4,
        'maxOutputTokens' => 400
    ]
];

// Mismos modelos que te funcionaron en Vita Sanctorum
$modelos = [
    'gemini-3.5-flash-lite',
    'gemini-3.8-flash'
];

$textoGenerado = null;
$ultimoError = '';

foreach ($modelos as $modelo) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=" . urlencode($apiKey);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        $ultimoError = 'Error de cURL: ' . $curlError;
        continue;
    }

    $data = json_decode($response, true);

    if ($httpCode === 200 && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
        $textoGenerado = trim($data['candidates'][0]['content']['parts'][0]['text']);
        break;
    } else {
        $ultimoError = $data['error']['message'] ?? "Error HTTP {$httpCode} ({$modelo})";
    }
}

ob_clean();
if ($textoGenerado) {
    echo json_encode([
        'ok' => true,
        'respuesta' => $textoGenerado
    ]);
} else {
    error_log("Error API Gemini (Martha Cecilia): " . $ultimoError);
    echo json_encode([
        'ok' => false,
        'respuesta' => 'En este momento no pude conectar con el asistente. Puedes escribirle directo a Martha Cecilia al 8985-5100.',
        'debug' => $ultimoError
    ]);
}