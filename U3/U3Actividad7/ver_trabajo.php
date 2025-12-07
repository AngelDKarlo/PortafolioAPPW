<?php
require_once 'config.php';
require_once 'notificaciones.php';
requireLogin();

$db = getDB();
$id_trabajo = $_GET['id'] ?? 0;
$mensaje = '';
$error = '';

// Obtener información del trabajo
$stmt = $db->prepare("
    SELECT t.*, u.nombre as nombre_publicador, u.email as email_publicador,
    (SELECT COUNT(*) FROM postulaciones WHERE id_trabajo = t.id AND id_candidato = ?) as ya_postulado
    FROM trabajos t
    JOIN usuarios u ON u.id = t.id_usuario
    WHERE t.id = ? AND t.estado = 'aprobado'
");
$stmt->execute([$_SESSION['usuario_id'], $id_trabajo]);
$trabajo = $stmt->fetch();

if (!$trabajo) {
    header('Location: index.php');
    exit;
}

// Procesar postulación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$trabajo['ya_postulado']) {
    $mensaje_postulacion = trim($_POST['mensaje'] ?? '');
    
    if (empty($mensaje_postulacion)) {
        $error = 'Por favor, escribe un mensaje para el empleador';
    } else {
        // Verificar que no sea el propio publicador
        if ($trabajo['id_usuario'] == $_SESSION['usuario_id']) {
            $error = 'No puedes postularte a tu propio trabajo';
        } else {
            $stmt = $db->prepare("
                INSERT INTO postulaciones (id_trabajo, id_candidato, mensaje)
                VALUES (?, ?, ?)
            ");
            
            if ($stmt->execute([$id_trabajo, $_SESSION['usuario_id'], $mensaje_postulacion])) {
                // Enviar notificación al publicador del trabajo
                notificarNuevaPostulacion($id_trabajo, $_SESSION['usuario_id']);
                
                $mensaje = '¡Postulación enviada exitosamente! El empleador recibirá una notificación.';
                
                // Actualizar el estado de ya_postulado
                $trabajo['ya_postulado'] = 1;
            } else {
                $error = 'Error al enviar la postulación';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($trabajo['titulo']); ?> - Tablón de Trabajos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar nav a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .back-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .trabajo-detail {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 40px;
            margin-bottom: 30px;
        }
        
        .trabajo-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        
        .trabajo-header h1 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .trabajo-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            color: #666;
            font-size: 14px;
        }
        
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .badge-primary {
            background: #cce5ff;
            color: #004085;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .section p {
            color: #555;
            line-height: 1.8;
            white-space: pre-wrap;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-item strong {
            display: block;
            color: #666;
            font-size: 12px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .info-item span {
            color: #333;
            font-size: 16px;
            font-weight: 600;
        }
        
        .postulacion-form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .postulacion-form h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            min-height: 150px;
            resize: vertical;
            margin-bottom: 15px;
        }
        
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn-submit {
            padding: 12px 30px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .ya-postulado {
            background: #d4edda;
            border: 2px solid #c3e6cb;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: #155724;
        }
        
        .ya-postulado h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>💼 Detalle del Trabajo</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="mis_postulaciones.php">Mis Postulaciones</a>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <a href="index.php" class="back-link">← Volver al tablón</a>
        
        <?php if ($mensaje): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="trabajo-detail">
            <div class="trabajo-header">
                <h1><?php echo htmlspecialchars($trabajo['titulo']); ?></h1>
                <div class="trabajo-meta">
                    <span>📤 Publicado por: <?php echo htmlspecialchars($trabajo['nombre_publicador']); ?></span>
                    <span>📅 <?php echo date('d/m/Y', strtotime($trabajo['fecha_publicacion'])); ?></span>
                    <span class="badge badge-primary">
                        <?php
                            $tipos = [
                                'tiempo_completo' => 'Tiempo Completo',
                                'medio_tiempo' => 'Medio Tiempo',
                                'freelance' => 'Freelance',
                                'practicas' => 'Prácticas'
                            ];
                            echo $tipos[$trabajo['tipo']] ?? $trabajo['tipo'];
                        ?>
                    </span>
                </div>
            </div>
            
            <div class="info-grid">
                <?php if ($trabajo['ubicacion']): ?>
                    <div class="info-item">
                        <strong>📍 Ubicación</strong>
                        <span><?php echo htmlspecialchars($trabajo['ubicacion']); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($trabajo['salario']): ?>
                    <div class="info-item">
                        <strong>💰 Salario</strong>
                        <span><?php echo htmlspecialchars($trabajo['salario']); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="section">
                <h2>📋 Descripción del trabajo</h2>
                <p><?php echo nl2br(htmlspecialchars($trabajo['descripcion'])); ?></p>
            </div>
            
            <?php if ($trabajo['ya_postulado']): ?>
                <div class="ya-postulado">
                    <h3>✓ Ya te has postulado a este trabajo</h3>
                    <p>El empleador revisará tu postulación y te notificaremos cuando haya una respuesta.</p>
                </div>
            <?php elseif ($trabajo['id_usuario'] == $_SESSION['usuario_id']): ?>
                <div class="alert alert-info">
                    Este es tu trabajo publicado. Puedes ver los candidatos desde 
                    <a href="mis_trabajos.php">Mis Trabajos</a>.
                </div>
            <?php else: ?>
                <div class="postulacion-form">
                    <h2>📝 Postularme a este trabajo</h2>
                    <p style="color: #666; margin-bottom: 20px;">
                        Escribe un mensaje para el empleador explicando por qué eres el candidato ideal.
                    </p>
                    
                    <form method="POST">
                        <textarea name="mensaje" 
                                  placeholder="Cuéntale al empleador sobre tu experiencia, habilidades y por qué te interesa este trabajo..." 
                                  required></textarea>
                        <button type="submit" class="btn-submit">Enviar Postulación</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
