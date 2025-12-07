<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$pin = limpiarEntrada($_GET['pin'] ?? '');
$pregunta_num = intval($_GET['pregunta'] ?? 0);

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

// Cargar kahoot
$kahoot = cargarDatos($partida['kahoot_codigo']);

if (!isset($kahoot['preguntas'][$pregunta_num])) {
    responderJSON(false, 'Pregunta no encontrada');
    exit;
}

$pregunta = $kahoot['preguntas'][$pregunta_num];

// Para el host, incluir la respuesta correcta
responderJSON(true, 'Pregunta obtenida', ['pregunta' => $pregunta]);
