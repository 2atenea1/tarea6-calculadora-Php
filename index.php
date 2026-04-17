<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// 1. Capturar datos del Body (JSON)
$body = json_decode(file_get_contents("php://input"), true);

// 2. Capturar datos del Path (ej: /index.php/suma/10/5)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($uri, '/'));

// --- EL FIX AQUÍ ---
// Si el primer elemento es 'index.php', lo eliminamos de la lista para no confundirlo con una operación
if (isset($parts[0]) && $parts[0] === 'index.php') {
    array_shift($parts);
}
// -------------------

// Ahora sí, asignamos con prioridades
$op = $parts[0] ?? ($_GET['op'] ?? ($body['op'] ?? 'suma'));
$a  = $parts[1] ?? ($_GET['a']  ?? ($body['a']  ?? 0));
$b  = $parts[2] ?? ($_GET['b']  ?? ($body['b']  ?? 0));

$resultado = 0;

switch ($op) {
    case 'suma':           $resultado = $a + $b; break;
    case 'resta':          $resultado = $a - $b; break;
    case 'multiplicacion': $resultado = $a * $b; break;
    case 'division':       $resultado = ($b != 0) ? $a / $b : "Error: Div 0"; break;
    default:               $resultado = "Op. no válida: " . $op; break;
}

echo json_encode([
    "resultado" => $resultado,
    "operacion_detectada" => $op,
    "metodo" => $_SERVER['REQUEST_METHOD']
]);