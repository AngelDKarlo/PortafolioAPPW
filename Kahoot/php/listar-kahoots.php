<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$dataDir = '../data';
$kahoots = [];

if (!is_dir($dataDir)) {
    responderJSON(false, 'Directorio de datos no encontrado');
    exit;
}

$archivos = glob($dataDir . '/kahoot_*.json');

foreach ($archivos as $archivo) {
    $contenido = file_get_contents($archivo);
    $kahoot = json_decode($contenido, true);
    
    if ($kahoot) {
        $kahoots[] = [
            'codigo' => $kahoot['codigo'],
            'titulo' => $kahoot['titulo'],
            'descripcion' => $kahoot['descripcion'] ?? '',
            'total_preguntas' => count($kahoot['preguntas']),
            'fecha_creacion' => $kahoot['fecha_creacion'] ?? ''
        ];
    }
}

// Ordenar por fecha de creación (más recientes primero)
usort($kahoots, function($a, $b) {
    return strcmp($b['fecha_creacion'], $a['fecha_creacion']);
});

responderJSON(true, 'Kahoots cargados', ['kahoots' => $kahoots]);
