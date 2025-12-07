<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Verificar que sea una petición GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderJSON(false, 'Método no permitido');
}

// Obtener parámetros
$codigo = isset($_GET['codigo']) ? limpiarEntrada($_GET['codigo']) : '';

if (empty($codigo)) {
    responderJSON(false, 'El código es obligatorio');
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

// Preparar preguntas (sin indicar cuáles son correctas)
$preguntas = [];
foreach ($kahoot['preguntas'] as $index => $pregunta) {
    $respuestas = [];
    foreach ($pregunta['respuestas'] as $respuesta) {
        if (!empty($respuesta['texto'])) {
            $respuestas[] = [
                'id' => $respuesta['id'],
                'texto' => $respuesta['texto']
            ];
        }
    }
    
    $preguntas[] = [
        'id' => $index + 1,
        'pregunta' => $pregunta['pregunta'],
        'respuestas' => $respuestas,
        'tiempo' => isset($pregunta['tiempo']) ? $pregunta['tiempo'] : 30
    ];
}

// Devolver todas las preguntas
responderJSON(true, 'Preguntas cargadas', [
    'titulo' => $kahoot['titulo'],
    'preguntas' => $preguntas
]);
?>
