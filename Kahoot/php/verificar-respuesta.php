<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(false, 'Método no permitido');
}

// Obtener los datos JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validar datos
$codigo = isset($data['codigo']) ? limpiarEntrada($data['codigo']) : '';
$preguntaId = isset($data['pregunta_id']) ? intval($data['pregunta_id']) : 0;
$respuestaId = isset($data['respuesta_id']) ? intval($data['respuesta_id']) : 0;
$tiempoRestante = isset($data['tiempo_restante']) ? intval($data['tiempo_restante']) : 0;

if (empty($codigo)) {
    responderJSON(false, 'El código es obligatorio');
}

if ($preguntaId <= 0) {
    responderJSON(false, 'ID de pregunta inválido');
}

if ($respuestaId <= 0) {
    responderJSON(false, 'ID de respuesta inválido');
}

// Verificar si el Kahoot existe
if (!codigoExiste($codigo)) {
    responderJSON(false, 'El código no existe');
}

// Cargar datos del Kahoot
$kahoot = cargarDatos("kahoot_$codigo.json");

if ($kahoot === null) {
    responderJSON(false, 'Error al cargar el Kahoot');
}

// Verificar que la pregunta existe
if ($preguntaId > count($kahoot['preguntas'])) {
    responderJSON(false, 'Pregunta no encontrada');
}

$pregunta = $kahoot['preguntas'][$preguntaId - 1];

// Verificar la respuesta
$correcta = false;
$respuestaCorrecta = null;

foreach ($pregunta['respuestas'] as $respuesta) {
    if ($respuesta['id'] == $respuestaId && $respuesta['correcta'] === true) {
        $correcta = true;
    }
    if ($respuesta['correcta'] === true) {
        $respuestaCorrecta = $respuesta['id'];
    }
}

// Calcular puntos (basado en tiempo restante y si es correcta)
$puntos = 0;
if ($correcta) {
    // Puntos base: 1000
    // Bonus por velocidad: hasta 1000 puntos adicionales
    $tiempoTotal = isset($pregunta['tiempo']) ? $pregunta['tiempo'] : 30;
    $bonusVelocidad = round(($tiempoRestante / $tiempoTotal) * 1000);
    $puntos = 1000 + $bonusVelocidad;
}

responderJSON(true, 'Respuesta verificada', [
    'correcta' => $correcta,
    'puntos' => $puntos,
    'respuesta_correcta' => $respuestaCorrecta
]);
?>
