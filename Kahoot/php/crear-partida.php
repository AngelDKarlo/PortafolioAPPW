<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$kahoot_codigo = limpiarEntrada($datos['kahoot_codigo'] ?? '');

if (empty($kahoot_codigo)) {
    responderJSON(false, 'Código de kahoot requerido');
    exit;
}

// Verificar que el kahoot existe
if (!codigoExiste($kahoot_codigo)) {
    responderJSON(false, 'El kahoot no existe');
    exit;
}

// Cargar datos del kahoot
$kahoot = cargarDatos($kahoot_codigo);

// Generar PIN único de 6 dígitos para la partida
function generarPINUnico() {
    global $dataDir;
    do {
        $pin = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $archivo = $dataDir . '/partida_' . $pin . '.json';
    } while (file_exists($archivo));
    return $pin;
}

$pin = generarPINUnico();

// Crear estructura de la partida
$partida = [
    'pin' => $pin,
    'kahoot_codigo' => $kahoot_codigo,
    'kahoot_titulo' => $kahoot['titulo'],
    'total_preguntas' => count($kahoot['preguntas']),
    'estado' => 'esperando', // esperando, jugando, finalizada
    'jugadores' => [],
    'pregunta_actual' => 0,
    'respuestas_actuales' => [],
    'fecha_creacion' => date('Y-m-d H:i:s'),
    'host' => true
];

// Guardar partida
$archivo = $dataDir . '/partida_' . $pin . '.json';
file_put_contents($archivo, json_encode($partida, JSON_PRETTY_PRINT));

responderJSON(true, 'Partida creada', [
    'pin' => $pin,
    'kahoot' => [
        'codigo' => $kahoot_codigo,
        'titulo' => $kahoot['titulo'],
        'descripcion' => $kahoot['descripcion'] ?? '',
        'total_preguntas' => count($kahoot['preguntas'])
    ]
]);
