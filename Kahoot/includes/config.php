<?php
// Configuración de la base de datos (usando archivos JSON para simplicidad)
define('DATA_DIR', __DIR__ . '/../data/');

// Asegurar que el directorio de datos existe
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

// Función para generar código único de 6 dígitos
function generarCodigo() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// Función para verificar si un código existe
function codigoExiste($codigo) {
    $archivo = DATA_DIR . "kahoot_$codigo.json";
    return file_exists($archivo);
}

// Función para generar código único que no exista
function generarCodigoUnico() {
    do {
        $codigo = generarCodigo();
    } while (codigoExiste($codigo));
    return $codigo;
}

// Función para guardar datos
function guardarDatos($archivo, $datos) {
    $ruta = DATA_DIR . $archivo;
    return file_put_contents($ruta, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Función para cargar datos
function cargarDatos($archivo) {
    $ruta = DATA_DIR . $archivo;
    if (!file_exists($ruta)) {
        return null;
    }
    $contenido = file_get_contents($ruta);
    return json_decode($contenido, true);
}

// Función para validar entrada
function limpiarEntrada($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Respuesta JSON
function responderJSON($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
