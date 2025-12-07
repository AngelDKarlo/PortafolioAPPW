<?php
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'single';
$n = isset($_GET['n']) ? intval($_GET['n']) : 1;
$start = isset($_GET['start']) ? intval($_GET['start']) : 1;
$end = isset($_GET['end']) ? intval($_GET['end']) : 10;
$max = isset($_GET['max']) ? intval($_GET['max']) : 10;

if ($n < 1) $n = 1;
if ($start < 1) $start = 1;
if ($end < $start) $end = $start;
if ($max < 1) $max = 10;

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tablas de multiplicar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Tablas de multiplicar</h1>

        <section class="controls">
            <form method="get" novalidate>
                <div class="row">
                    <label>
                        <input type="radio" name="mode" value="single" <?php if ($mode !== 'range') echo 'checked'; ?>>
                        Tabla de un número
                    </label>
                    <label>
                        <input type="radio" name="mode" value="range" <?php if ($mode === 'range') echo 'checked'; ?>>
                        Rango de tablas
                    </label>
                </div>

                <div class="row">
                    <label> Número: <input type="number" name="n" min="1" max="100" value="<?php echo e($n); ?>"> </label>
                    <label> Multiplicadores (hasta): <input type="number" name="max" min="1" max="100" value="<?php echo e($max); ?>"> </label>
                </div>

                <div class="row">
                    <label> Desde: <input type="number" name="start" min="1" max="100" value="<?php echo e($start); ?>"> </label>
                    <label> Hasta: <input type="number" name="end" min="1" max="100" value="<?php echo e($end); ?>"> </label>
                </div>

                <div class="actions">
                    <button type="submit">Generar</button>
                    <a class="reset" href="index.php">Restablecer</a>
                </div>
            </form>
        </section>

        <section class="output">
            <?php if ($mode === 'range'): ?>
                <h2>Tablas de <?php echo e($start); ?> a <?php echo e($end); ?> (hasta <?php echo e($max); ?>)</h2>
                <div class="tables">
                    <?php for ($i = $start; $i <= $end; $i++): ?>
                        <article class="table-card">
                            <h3>Tabla del <?php echo e($i); ?></h3>
                            <ul>
                                <?php for ($j = 1; $j <= $max; $j++): ?>
                                    <li><?php echo e($i); ?> × <?php echo e($j); ?> = <strong><?php echo e($i * $j); ?></strong></li>
                                <?php endfor; ?>
                            </ul>
                        </article>
                    <?php endfor; ?>
                </div>
            <?php else: ?>
                <h2>Tabla del <?php echo e($n); ?> (hasta <?php echo e($max); ?>)</h2>
                <div class="tables single">
                    <article class="table-card">
                        <ul>
                            <?php for ($j = 1; $j <= $max; $j++): ?>
                                <li><?php echo e($n); ?> × <?php echo e($j); ?> = <strong><?php echo e($n * $j); ?></strong></li>
                            <?php endfor; ?>
                        </ul>
                    </article>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
