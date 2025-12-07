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

// Eliminar archivo de partida
$archivo_partida = $dataDir . '/partida_' . $pin . '.json';
if (file_exists($archivo_partida)) {
    unlink($archivo_partida);
}

responderJSON(true, 'Partida cancelada');
