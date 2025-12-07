<?php
/**
 * Script PHP para manejar la carga de archivos al servidor
 * Soporta PDF, Word y Excel
 */

header('Content-Type: application/json');

// Configuración
$uploadDir = 'uploads/';
$maxFileSize = 10 * 1024 * 1024; // 10 MB
$allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

// Respuesta JSON
$response = [
    'success' => false,
    'message' => '',
    'filename' => '',
    'filepath' => ''
];

try {
    // Verificar que se haya enviado un archivo
    if (!isset($_FILES['file'])) {
        throw new Exception('No se recibió ningún archivo');
    }
    
    $file = $_FILES['file'];
    
    // Verificar errores de carga
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al cargar el archivo: ' . $file['error']);
    }
    
    // Verificar tamaño del archivo
    if ($file['size'] > $maxFileSize) {
        throw new Exception('El archivo es demasiado grande. Máximo: ' . ($maxFileSize / 1024 / 1024) . ' MB');
    }
    
    // Obtener extensión del archivo
    $filename = $file['name'];
    $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Verificar extensión permitida
    if (!in_array($fileExtension, $allowedExtensions)) {
        throw new Exception('Tipo de archivo no permitido. Permitidos: ' . implode(', ', $allowedExtensions));
    }
    
    // Crear directorio de uploads si no existe
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Generar nombre único para el archivo
    $newFilename = uniqid() . '_' . time() . '.' . $fileExtension;
    $targetPath = $uploadDir . $newFilename;
    
    // Mover archivo al directorio de uploads
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $response['success'] = true;
        $response['message'] = 'Archivo cargado exitosamente';
        $response['filename'] = $filename;
        $response['filepath'] = $targetPath;
        $response['size'] = $file['size'];
        $response['type'] = $file['type'];
    } else {
        throw new Exception('Error al mover el archivo al directorio de uploads');
    }
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
