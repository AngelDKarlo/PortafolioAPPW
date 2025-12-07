<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$pin = limpiarEntrada($datos['pin'] ?? '');
$nombre_jugador = limpiarEntrada($datos['nombre'] ?? '');

if (empty($pin) || empty($nombre_jugador)) {
    responderJSON(false, 'PIN y nombre requeridos');
    exit;
}

// Verificar que la partida existe
$archivo = $dataDir . '/partida_' . $pin . '.json';
if (!file_exists($archivo)) {
    responderJSON(false, 'La partida no existe');
    exit;
}

// Cargar partida
$contenido = file_get_contents($archivo);
$partida = json_decode($contenido, true);

// Verificar que la partida está en estado esperando
if ($partida['estado'] !== 'esperando') {
    responderJSON(false, 'La partida ya comenzó');
    exit;
}

// Verificar que el nombre no esté duplicado
foreach ($partida['jugadores'] as $jugador) {
    if (strtolower($jugador['nombre']) === strtolower($nombre_jugador)) {
        responderJSON(false, 'Ese nombre ya está en uso');
        exit;
    }
}

// Generar ID único para el jugador
$jugador_id = uniqid('jugador_', true);

// Agregar jugador
$partida['jugadores'][] = [
    'id' => $jugador_id,
    'nombre' => $nombre_jugador,
    'puntos' => 0,
    'fecha_union' => date('Y-m-d H:i:s')
];

// Guardar partida actualizada
file_put_contents($archivo, json_encode($partida, JSON_PRETTY_PRINT));

responderJSON(true, 'Unido a la partida', [
    'jugador_id' => $jugador_id,
    'partida' => [
        'pin' => $pin,
        'kahoot_titulo' => $partida['kahoot_titulo'],
        'total_jugadores' => count($partida['jugadores'])
    ]
]);
