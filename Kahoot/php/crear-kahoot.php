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
if (empty($data['titulo'])) {
    responderJSON(false, 'El título es obligatorio');
}

if (empty($data['preguntas']) || !is_array($data['preguntas'])) {
    responderJSON(false, 'Debe haber al menos una pregunta');
}

if (count($data['preguntas']) < 1) {
    responderJSON(false, 'Debe haber al menos una pregunta');
}

// Validar cada pregunta
foreach ($data['preguntas'] as $index => $pregunta) {
    if (empty($pregunta['pregunta'])) {
        responderJSON(false, "La pregunta #" . ($index + 1) . " está vacía");
    }
    
    if (empty($pregunta['respuestas']) || count($pregunta['respuestas']) < 2) {
        responderJSON(false, "La pregunta #" . ($index + 1) . " debe tener al menos 2 respuestas");
    }
    
    // Verificar que haya al menos una respuesta correcta
    $tieneCorrecta = false;
    foreach ($pregunta['respuestas'] as $respuesta) {
        if (!empty($respuesta['texto']) && $respuesta['correcta'] === true) {
            $tieneCorrecta = true;
            break;
        }
    }
    
    if (!$tieneCorrecta) {
        responderJSON(false, "La pregunta #" . ($index + 1) . " debe tener al menos una respuesta correcta");
    }
}

// Generar código único
$codigo = generarCodigoUnico();

// Preparar datos del Kahoot
$kahoot = [
    'codigo' => $codigo,
    'titulo' => limpiarEntrada($data['titulo']),
    'descripcion' => isset($data['descripcion']) ? limpiarEntrada($data['descripcion']) : '',
    'preguntas' => $data['preguntas'],
    'fecha_creacion' => date('Y-m-d H:i:s'),
    'total_preguntas' => count($data['preguntas'])
];

// Guardar el Kahoot
if (guardarDatos("kahoot_$codigo.json", $kahoot)) {
    responderJSON(true, 'Kahoot creado exitosamente', [
        'codigo' => $codigo,
        'titulo' => $kahoot['titulo'],
        'total_preguntas' => $kahoot['total_preguntas']
    ]);
} else {
    responderJSON(false, 'Error al guardar el Kahoot');
}
?>
