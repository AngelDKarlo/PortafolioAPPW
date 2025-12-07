<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$pin = limpiarEntrada($datos['pin'] ?? '');
$pregunta = intval($datos['pregunta'] ?? 0);

if (empty($pin)) {
    responderJSON(false, 'PIN requerido');
    exit;
}

// Cargar partida
$archivo_partida = $dataDir . '/partida_' . $pin . '.json';
if (!file_exists($archivo_partida)) {
    responderJSON(false, 'La partida no existe');
    exit;
}

$partida = json_decode(file_get_contents($archivo_partida), true);

// Actualizar pregunta actual y limpiar respuestas
$partida['pregunta_actual'] = $pregunta;
$partida['respuestas_actuales'] = [];

// Guardar partida actualizada
file_put_contents($archivo_partida, json_encode($partida, JSON_PRETTY_PRINT));

responderJSON(true, 'Pregunta actualizada', ['pregunta_actual' => $pregunta]);
