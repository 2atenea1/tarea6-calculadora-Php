<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// 1. Capturar datos del Body (JSON)
$body = json_decode(file_get_contents("php://input"), true);

// 2. Capturar datos del Path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($uri, '/'));

// Limpieza de 'index.php' si aparece en la ruta
if (isset($parts[0]) && $parts[0] === 'index.php') {
    array_shift($parts);
}

// --- MEJORA DE DETECCIÓN ---
// Solo asignamos desde $parts si el valor no está vacío. 
// Si está vacío, saltamos a buscar en Query ($_GET) o Body.
$op = (!empty($parts[0])) ? $parts[0] : ($_GET['op'] ?? ($body['op'] ?? 'suma'));
$a  = (isset($parts[1]) && $parts[1] !== "") ? $parts[1] : ($_GET['a'] ?? ($body['a'] ?? 0));
$b  = (isset($parts[2]) && $parts[2] !== "") ? $parts[2] : ($_GET['b'] ?? ($body['b'] ?? 0));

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
    "operacion" => $op,
    "metodo" => $_SERVER['REQUEST_METHOD']
]);
