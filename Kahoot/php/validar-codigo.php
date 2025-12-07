<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Verificar que sea una petición GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderJSON(false, 'Método no permitido');
}

// Obtener el código
$codigo = isset($_GET['codigo']) ? limpiarEntrada($_GET['codigo']) : '';

if (empty($codigo)) {
    responderJSON(false, 'El código es obligatorio');
}

// Validar formato del código (6 dígitos)
if (!preg_match('/^\d{6}$/', $codigo)) {
    responderJSON(false, 'El código debe tener 6 dígitos');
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

// Devolver información básica (sin las respuestas correctas)
$info = [
    'codigo' => $kahoot['codigo'],
    'titulo' => $kahoot['titulo'],
    'descripcion' => $kahoot['descripcion'],
    'total_preguntas' => $kahoot['total_preguntas']
];

responderJSON(true, 'Kahoot encontrado', $info);
?>
