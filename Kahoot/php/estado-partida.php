<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$pin = limpiarEntrada($_GET['pin'] ?? '');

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

// Cargar y devolver estado de la partida
$contenido = file_get_contents($archivo);
$partida = json_decode($contenido, true);

responderJSON(true, 'Estado de la partida', ['partida' => $partida]);
