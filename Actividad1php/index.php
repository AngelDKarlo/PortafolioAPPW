<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Multiplicar</title>
</head>
<body id="body">
    <h2>Generador de Tabla de Multiplicar</h2>

    <form method="post">
        <label for="numero">Número:</label>
        <input type="number" id="numero" name="numero" required>
        <br><br>
        <label for="veces">Veces:</label>
        <input type="number" id="veces" name="veces" required>
        <br><br>
        <input type="submit" value="Generar Tabla">
    </form>

    <?php
    if (isset($_POST['numero']) && isset($_POST['veces'])) { //$_server requestMetoh == post" 
        $numero = intval($_POST['numero']);//y $_post
        $veces = intval($_POST['veces']);
        
        echo "<div id='resultado'>";
        echo "<table class='hola'>";
        echo "<tr>
                <th>Número</th>
                <th>Multiplicador</th>
                <th>Resultado</th>
              </tr>";
        
        for ($i = 1; $i <= $veces; $i++) {
            echo "<tr>";
            echo "<td>$numero</td>";
            echo "<td>$i</td>";
            echo "<td>" . ($numero * $i) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "</div>";
    }
    ?>
</body>
</html>
