<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$pin = limpiarEntrada($datos['pin'] ?? '');

if (empty($pin)) {
    responderJSON(false, 'PIN requerido');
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

// Verificar que haya al menos un jugador
if (count($partida['jugadores']) === 0) {
    responderJSON(false, 'Debe haber al menos un jugador para iniciar');
    exit;
}

// Cambiar estado a jugando
$partida['estado'] = 'jugando';
$partida['pregunta_actual'] = 0;
$partida['respuestas_actuales'] = [];
$partida['fecha_inicio'] = date('Y-m-d H:i:s');

// Guardar partida actualizada
file_put_contents($archivo, json_encode($partida, JSON_PRETTY_PRINT));

responderJSON(true, 'Partida iniciada', ['partida' => $partida]);
