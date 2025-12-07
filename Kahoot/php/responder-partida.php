<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
$pin = limpiarEntrada($datos['pin'] ?? '');
$jugador_id = limpiarEntrada($datos['jugador_id'] ?? '');
$respuesta_id = intval($datos['respuesta_id'] ?? 0);
$tiempo_restante = intval($datos['tiempo_restante'] ?? 0);

if (empty($pin) || empty($jugador_id)) {
    responderJSON(false, 'PIN y jugador_id requeridos');
    exit;
}

// Cargar partida
$archivo_partida = $dataDir . '/partida_' . $pin . '.json';
if (!file_exists($archivo_partida)) {
    responderJSON(false, 'La partida no existe');
    exit;
}

$partida = json_decode(file_get_contents($archivo_partida), true);

// Verificar que el juego está en curso
if ($partida['estado'] !== 'jugando') {
    responderJSON(false, 'El juego no está en curso');
    exit;
}

// Cargar kahoot y pregunta actual
$kahoot = cargarDatos($partida['kahoot_codigo']);
$pregunta_actual = $kahoot['preguntas'][$partida['pregunta_actual']];

// Verificar respuesta correcta
$es_correcta = false;
$puntos = 0;

foreach ($pregunta_actual['respuestas'] as $idx => $respuesta) {
    if (($idx + 1) === $respuesta_id && $respuesta['correcta']) {
        $es_correcta = true;
        
        // Calcular puntos: 1000 base + bonus por velocidad
        $tiempo_total = $pregunta_actual['tiempo'];
        $puntos = 1000 + round(($tiempo_restante / $tiempo_total) * 1000);
        break;
    }
}

// Actualizar puntos del jugador
foreach ($partida['jugadores'] as &$jugador) {
    if ($jugador['id'] === $jugador_id) {
        $jugador['puntos'] += $puntos;
        break;
    }
}

// Registrar respuesta actual
$partida['respuestas_actuales'][] = [
    'jugador_id' => $jugador_id,
    'respuesta_id' => $respuesta_id,
    'es_correcta' => $es_correcta,
    'puntos' => $puntos,
    'tiempo' => $tiempo_restante
];

// Guardar partida actualizada
file_put_contents($archivo_partida, json_encode($partida, JSON_PRETTY_PRINT));

responderJSON(true, 'Respuesta registrada', [
    'correcta' => $es_correcta,
    'puntos' => $puntos
]);
