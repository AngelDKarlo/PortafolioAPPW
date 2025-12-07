<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $mensaje = $_POST['mensaje'];

        $texto = "Nombre: $nombre\nMensaje: $mensaje\n-------------------\n";

        $archivo = fopen("mensajes.txt", "a");

        fwrite($archivo, $texto);
        //fwrite($archivo, "$nombre|$mensaje|".date("Y-m-d H:i:s")."\n");

        fclose($archivo);

        echo "Mensaje guardado con éxito.";
        require 'index.php';
    }
?>