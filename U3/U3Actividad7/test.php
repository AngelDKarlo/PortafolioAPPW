<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test - Tablón de Trabajos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .test-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .test-item.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .test-item.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .test-item.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        
        .icon {
            font-size: 24px;
        }
        
        .links {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .links a {
            display: block;
            padding: 12px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .links a:hover {
            transform: translateY(-2px);
            background: #5568d3;
        }
        
        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #2196F3;
        }
        
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
        }
        
        .info-box p {
            color: #555;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Verificación del Sistema</h1>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $tests = [];
        
        // Test 1: Archivo config.php
        if (file_exists('config.php')) {
            $tests[] = ['success', '✓', 'Archivo config.php encontrado'];
            require_once 'config.php';
        } else {
            $tests[] = ['error', '✗', 'Archivo config.php NO encontrado'];
        }
        
        // Test 2: Conexión a base de datos
        try {
            $db = getDB();
            $tests[] = ['success', '✓', 'Conexión a base de datos exitosa'];
            
            // Test 3: Verificar tablas
            $tables = ['usuarios', 'trabajos', 'postulaciones', 'notificaciones'];
            $all_exist = true;
            foreach ($tables as $table) {
                $stmt = $db->query("SHOW TABLES LIKE '$table'");
                if ($stmt->rowCount() == 0) {
                    $all_exist = false;
                    $tests[] = ['error', '✗', "Tabla '$table' NO existe"];
                }
            }
            if ($all_exist) {
                $tests[] = ['success', '✓', 'Todas las tablas existen'];
            }
            
            // Test 4: Verificar usuario admin
            $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'admin'");
            $result = $stmt->fetch();
            if ($result['total'] > 0) {
                $tests[] = ['success', '✓', 'Usuario administrador existe'];
            } else {
                $tests[] = ['warning', '⚠', 'No hay usuarios administradores'];
            }
            
            // Test 5: Contar registros
            $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
            $usuarios = $stmt->fetch()['total'];
            $tests[] = ['success', '✓', "Base de datos tiene $usuarios usuario(s)"];
            
        } catch (Exception $e) {
            $tests[] = ['error', '✗', 'Error de conexión: ' . $e->getMessage()];
        }
        
        // Test 6: Verificar archivos principales
        $archivos = [
            'login.php' => 'Login y registro',
            'index.php' => 'Página principal',
            'admin.php' => 'Panel admin',
            'notificaciones.php' => 'Sistema de notificaciones',
            'publicar_trabajo.php' => 'Publicar trabajo',
            'mis_trabajos.php' => 'Mis trabajos',
            'mis_postulaciones.php' => 'Mis postulaciones',
            'ver_trabajo.php' => 'Ver detalle trabajo',
            'ver_notificaciones.php' => 'Ver notificaciones'
        ];
        
        $archivos_ok = 0;
        foreach ($archivos as $archivo => $desc) {
            if (file_exists($archivo)) {
                $archivos_ok++;
            }
        }
        
        if ($archivos_ok == count($archivos)) {
            $tests[] = ['success', '✓', 'Todos los archivos PHP están presentes'];
        } else {
            $tests[] = ['warning', '⚠', "Solo $archivos_ok de " . count($archivos) . " archivos encontrados"];
        }
        
        // Test 7: PHPMailer
        if (file_exists('phpmailer/PHPMailer.php') || file_exists('vendor/autoload.php')) {
            $tests[] = ['success', '✓', 'PHPMailer instalado (emails disponibles)'];
        } else {
            $tests[] = ['warning', '⚠', 'PHPMailer NO instalado (sin emails - opcional)'];
        }
        
        // Mostrar resultados
        foreach ($tests as $test) {
            echo "<div class='test-item {$test[0]}'>";
            echo "<span class='icon'>{$test[1]}</span>";
            echo "<span>{$test[2]}</span>";
            echo "</div>";
        }
        ?>
        
        <div class="info-box">
            <h3>📋 Usuarios de Prueba</h3>
            <p>
                <strong>Administrador:</strong><br>
                Email: admin@tablon.com<br>
                Password: admin123<br><br>
                
                <strong>Usuario normal:</strong><br>
                Email: juan@example.com<br>
                Password: 123456
            </p>
        </div>
        
        <div class="links">
            <a href="login.php">🔐 Ir al Login</a>
            <a href="README.md" target="_blank">📖 Ver Documentación</a>
            <a href="INSTALACION_EMAIL.md" target="_blank">📧 Configurar Emails (Opcional)</a>
        </div>
    </div>
</body>
</html>
