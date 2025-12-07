<?php
// Archivos base
$pendientes = "pendientes.txt";
$completados = "completados.txt";
$no_completados = "no_completados.txt";

// Crear archivos si no existen
foreach ([$pendientes, $completados, $no_completados] as $file) {
    if (!file_exists($file)) {
        file_put_contents($file, "");
    }
}

// Agregar una nueva tarea
if (isset($_POST['agregar'])) {
    $tarea = trim($_POST['tarea']);
    $tiempo = intval($_POST['tiempo']); // tiempo en minutos
    if ($tarea !== "") {
        $timestamp = time() + ($tiempo * 60); // fecha límite
        file_put_contents($pendientes, "$tarea|$timestamp\n", FILE_APPEND);
    }
    header("Location: index.php");
    exit;
}

// Marcar como completada
if (isset($_GET['completar'])) {
    $lineas = file($pendientes, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $id = intval($_GET['completar']);
    if (isset($lineas[$id])) {
        file_put_contents($completados, explode('|', $lineas[$id])[0] . "\n", FILE_APPEND);
        unset($lineas[$id]);
        file_put_contents($pendientes, implode("\n", $lineas) . "\n");
    }
    header("Location: index.php");
    exit;
}

// Verificar expiradas (no completadas)
$lineas = file($pendientes, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$nuevas = [];
foreach ($lineas as $linea) {
    list($tarea, $timestamp) = explode('|', $linea);
    if (time() > intval($timestamp)) {
        file_put_contents($no_completados, "$tarea\n", FILE_APPEND);
    } else {
        $nuevas[] = $linea;
    }
}
file_put_contents($pendientes, implode("\n", $nuevas) . "\n");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>To-Do List con PHP</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        h2 { color: #333; }
        form { margin-bottom: 20px; }
        input, button { padding: 8px; margin: 5px; }
        .lista { background: white; padding: 10px; border-radius: 5px; width: 400px; }
        li { margin: 6px 0; }
    </style>
</head>
<body>
    <h2>📝 Lista de Tareas</h2>
    <form method="POST">
        <input type="text" name="tarea" placeholder="Nueva tarea..." required>
        <input type="number" name="tiempo" placeholder="Minutos" required min="1">
        <button type="submit" name="agregar">Agregar</button>
    </form>

    <div class="lista">
        <h3>Pendientes</h3>
        <ul>
            <?php
            $lineas = file($pendientes, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $i => $linea) {
                list($tarea, $timestamp) = explode('|', $linea);
                $restante = intval($timestamp) - time();
                $minutos = ceil($restante / 60);
                echo "<li>$tarea (⏱ $minutos min restantes)
                        <a href='?completar=$i'>✅ Completar</a>
                      </li>";
            }
            if (empty($lineas)) echo "<li>Sin tareas pendientes</li>";
            ?>
        </ul>
    </div>

    <div class="lista">
        <h3>Completadas</h3>
        <ul>
            <?php
            $lineas = file($completados, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $linea) echo "<li>✔️ $linea</li>";
            if (empty($lineas)) echo "<li>Ninguna completada aún</li>";
            ?>
        </ul>
    </div>

    <div class="lista">
        <h3>No completadas</h3>
        <ul>
            <?php
            $lineas = file($no_completados, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas as $linea) echo "<li>❌ $linea</li>";
            if (empty($lineas)) echo "<li>Ninguna tarea vencida</li>";
            ?>
        </ul>
    </div>
</body>
</html>
