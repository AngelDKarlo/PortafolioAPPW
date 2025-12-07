<?php
$dir = __DIR__;
$todosFile = $dir . "/todos.txt";
$noCompletadosFile = $dir . "/no_completados.txt";

if (file_exists($todosFile)) {
    $lines = file($todosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $remaining = [];
    $now = time();
    foreach ($lines as $line) {
        $parts = explode('|', $line, 4); // id|task|created_at|timeout
        if (count($parts) < 4) {
            continue;
        }
        list($id, $task, $created_at, $timeout) = $parts;
        $timeout = intval($timeout);
        if ($timeout > 0 && ($created_at + ($timeout * 60)) < $now) {
            $moved_at = $now;
            $out = $id . '|' . $task . '|' . $created_at . '|' . $moved_at . "\n";
            $fp = fopen($noCompletadosFile, "a");
            if ($fp) {
                fwrite($fp, $out);
                fclose($fp);
            }
        } else {
            $remaining[] = $line;
        }
    }
    $fp = fopen($todosFile, "w");
    if ($fp) {
        foreach ($remaining as $r) {
            fwrite($fp, $r . "\n");
        }
        fclose($fp);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
</head>
<body>
    <h2>Agregar tarea</h2>
    <form method="post" action="guardar.php">
        <input type="hidden" name="action" value="add">
        Tarea: <input type="text" name="task" required>
        Tiempo límite (minutos, 0 = sin límite): <input type="number" name="timeout" min="0" value="0">
        <input type="submit" value="Agregar">
    </form>

    <h2>Tareas pendientes</h2>
    <?php
    if (file_exists($todosFile)) {
        $lines = file($todosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (count($lines) === 0) {
            echo "<p>No hay tareas pendientes.</p>";
        } else {
            echo "<ul>";
            foreach ($lines as $line) {
                $parts = explode('|', $line, 4);
                if (count($parts) < 4) continue;
                list($id, $task, $created_at, $timeout) = $parts;
                $created_fmt = date("Y-m-d H:i:s", intval($created_at));
                $timeout_label = intval($timeout) > 0 ? intval($timeout) . " min" : "sin límite";
                echo "<li>";
                echo htmlspecialchars($task) . " (creada: $created_fmt, límite: $timeout_label) ";
                echo '<form style="display:inline" method="post" action="guardar.php">';
                echo '<input type="hidden" name="action" value="complete">';
                echo '<input type="hidden" name="id" value="' . htmlspecialchars($id) . '">';
                echo '<input type="submit" value="Marcar completada">';
                echo '</form>';
                echo "</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p>No hay tareas pendientes.</p>";
    }
    ?>

    <h2>Tareas completadas</h2>
    <?php
    $completosFile = $dir . "/completos.txt";
    if (file_exists($completosFile)) {
        $lines = file($completosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (count($lines) === 0) {
            echo "<p>No hay tareas completadas.</p>";
        } else {
            echo "<ul>";
            foreach ($lines as $line) {
                $parts = explode('|', $line, 4); // id|task|created_at|completed_at
                if (count($parts) < 4) continue;
                list($id, $task, $created_at, $completed_at) = $parts;
                echo "<li>" . htmlspecialchars($task) . " (creada: " . date("Y-m-d H:i:s", intval($created_at)) . ", completada: " . date("Y-m-d H:i:s", intval($completed_at)) . ")</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p>No hay tareas completadas.</p>";
    }
    ?>

    <h2>Tareas no completadas (vencidas)</h2>
    <?php
    if (file_exists($noCompletadosFile)) {
        $lines = file($noCompletadosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (count($lines) === 0) {
            echo "<p>No hay tareas no completadas.</p>";
        } else {
            echo "<ul>";
            foreach ($lines as $line) {
                $parts = explode('|', $line, 4); // id|task|created_at|moved_at
                if (count($parts) < 4) continue;
                list($id, $task, $created_at, $moved_at) = $parts;
                echo "<li>" . htmlspecialchars($task) . " (creada: " . date("Y-m-d H:i:s", intval($created_at)) . ", movida: " . date("Y-m-d H:i:s", intval($moved_at)) . ")</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p>No hay tareas no completadas.</p>";
    }
    ?>
</body>
</html>