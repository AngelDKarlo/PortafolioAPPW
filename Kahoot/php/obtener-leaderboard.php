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

// Cargar partida
$archivo_partida = $dataDir . '/partida_' . $pin . '.json';
if (!file_exists($archivo_partida)) {
    responderJSON(false, 'La partida no existe');
    exit;
}

$partida = json_decode(file_get_contents($archivo_partida), true);

// Ordenar jugadores por puntos
usort($partida['jugadores'], function($a, $b) {
    return $b['puntos'] - $a['puntos'];
});

responderJSON(true, 'Leaderboard obtenido', ['jugadores' => $partida['jugadores']]);
