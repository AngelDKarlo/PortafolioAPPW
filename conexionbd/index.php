<?php
require_once __DIR__ . '/conexion.php';

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
    $autor     = isset($_POST['autor']) ? trim($_POST['autor']) : '';
    $precio    = isset($_POST['precio']) ? trim($_POST['precio']) : '0';
    $editorial = isset($_POST['editorial']) ? trim($_POST['editorial']) : '';
    $enlace    = isset($_POST['enlace']) ? trim($_POST['enlace']) : '';

    if ($titulo === '' || $autor === '') {
        $mensaje = 'Título y autor son obligatorios.';
    } else {
        $mysqli = conexion();

        $stmt = $mysqli->prepare("INSERT INTO libros (titulo, autor, precio, editorial, enlace) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $precio_val = (float) str_replace(',', '.', $precio);
            $stmt->bind_param('ssdss', $titulo, $autor, $precio_val, $editorial, $enlace);

            if ($stmt->execute()) {
                $mensaje = 'Registro guardado correctamente.';
            } else {
                $mensaje = 'Error al guardar: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = 'Error en la preparación de la consulta: ' . $mysqli->error;
        }

        $mysqli->close();
    }
}

$libros = [];
$mysqli = conexion();
$result = $mysqli->query("SELECT id, titulo, autor, precio, editorial, enlace, creado_at FROM libros ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $libros[] = $row;
    }
    $result->free();
}
$mysqli->close();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro de libros</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        input[type="text"], input[type="number"] { width: 300px; padding: 6px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f7f7f7; }
        .mensaje { margin-bottom: 10px; color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Registrar libro</h1>

    <?php if ($mensaje): ?>
        <div class="<?php echo (strpos($mensaje, 'Error') !== false) ? 'error' : 'mensaje'; ?>">
            <?php echo htmlspecialchars($mensaje, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label>Título:<br>
                <input type="text" name="titulo" required value="<?php echo isset($_POST['titulo']) ? htmlspecialchars($_POST['titulo'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
            </label>
        </div>
        <div>
            <label>Autor:<br>
                <input type="text" name="autor" required value="<?php echo isset($_POST['autor']) ? htmlspecialchars($_POST['autor'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
            </label>
        </div>
        <div>
            <label>Precio:<br>
                <input type="text" name="precio" value="<?php echo isset($_POST['precio']) ? htmlspecialchars($_POST['precio'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') : '0.00'; ?>">
            </label>
        </div>
        <div>
            <label>Editorial:<br>
                <input type="text" name="editorial" value="<?php echo isset($_POST['editorial']) ? htmlspecialchars($_POST['editorial'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
            </label>
        </div>
        <div>
            <label>Enlace:<br>
                <input type="text" name="enlace" value="<?php echo isset($_POST['enlace']) ? htmlspecialchars($_POST['enlace'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
            </label>
        </div>
        <div style="margin-top:10px;">
            <button type="submit">Guardar</button>
        </div>
    </form>

    <h2>Libros registrados</h2>
    <?php if (count($libros) === 0): ?>
        <p>No hay registros.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Precio</th>
                    <th>Editorial</th>
                    <th>Enlace</th>
                    <th>Creado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($libros as $l): ?>
                    <tr>
                        <td><?php echo (int)$l['id']; ?></td>
                        <td><?php echo htmlspecialchars($l['titulo'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($l['autor'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($l['precio'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($l['editorial'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td>
                            <?php if (!empty($l['enlace'])): ?>
                                <a href="<?php echo htmlspecialchars($l['enlace'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?>" target="_blank">Ver</a>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($l['creado_at'], ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>