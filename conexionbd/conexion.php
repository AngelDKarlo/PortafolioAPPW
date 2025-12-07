<?php
function conexion() {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'librosbd'; 
    $mysqli = new mysqli($host, $user, $pass, $db);

    if ($mysqli->connect_error) {
        die('Error de conexión: ' . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8mb4');

    return $mysqli;
}
?>