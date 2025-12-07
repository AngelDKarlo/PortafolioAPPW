<?php
require_once 'config.php';
require_once 'notificaciones.php';
requireLogin();

$db = getDB();
$mensaje = '';

// Procesar aceptación o rechazo de candidatos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_postulacion = $_POST['id_postulacion'] ?? 0;
    $accion = $_POST['accion'] ?? '';
    
    // Verificar que la postulación pertenece a un trabajo del usuario actual
    $stmt = $db->prepare("
        SELECT p.*, t.id_usuario as id_publicador
        FROM postulaciones p
        JOIN trabajos t ON t.id = p.id_trabajo
        WHERE p.id = ?
    ");
    $stmt->execute([$id_postulacion]);
    $postulacion = $stmt->fetch();
    
    if ($postulacion && $postulacion['id_publicador'] == $_SESSION['usuario_id']) {
        if ($accion === 'aceptar') {
            $stmt = $db->prepare("UPDATE postulaciones SET estado = 'aceptado', fecha_respuesta = NOW() WHERE id = ?");
            if ($stmt->execute([$id_postulacion])) {
                notificarPostulacionAceptada($id_postulacion);
                $mensaje = 'Candidato aceptado exitosamente';
            }
        } elseif ($accion === 'rechazar') {
            $stmt = $db->prepare("UPDATE postulaciones SET estado = 'rechazado', fecha_respuesta = NOW() WHERE id = ?");
            if ($stmt->execute([$id_postulacion])) {
                notificarPostulacionRechazada($id_postulacion);
                $mensaje = 'Candidato rechazado';
            }
        }
    }
}

// Obtener los trabajos del usuario
$stmt = $db->prepare("
    SELECT t.*, 
    (SELECT COUNT(*) FROM postulaciones WHERE id_trabajo = t.id) as num_postulaciones,
    (SELECT COUNT(*) FROM postulaciones WHERE id_trabajo = t.id AND estado = 'pendiente') as pendientes
    FROM trabajos t
    WHERE t.id_usuario = ?
    ORDER BY t.fecha_publicacion DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$trabajos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Trabajos - Tablón de Trabajos</title>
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
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .trabajo-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .trabajo-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        
        .trabajo-header h3 {
            color: #333;
            margin-bottom: 8px;
        }
        
        .trabajo-meta {
            font-size: 13px;
            color: #666;
        }
        
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .postulaciones-section {
            margin-top: 20px;
        }
        
        .postulaciones-section h4 {
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .candidato-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .candidato-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }
        
        .candidato-info h5 {
            color: #333;
            margin-bottom: 5px;
        }
        
        .candidato-info p {
            color: #666;
            font-size: 13px;
        }
        
        .candidato-mensaje {
            color: #555;
            line-height: 1.6;
            margin: 15px 0;
            padding: 15px;
            background: white;
            border-radius: 5px;
        }
        
        .candidato-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #4caf50;
            color: white;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .toggle-candidatos {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .toggle-candidatos:hover {
            background: #5568d3;
        }
        
        .candidatos-list {
            display: none;
        }
        
        .candidatos-list.active {
            display: block;
        }
        
        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📋 Mis Trabajos Publicados</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="publicar_trabajo.php">+ Publicar</a>
            <a href="mis_postulaciones.php">Mis Postulaciones</a>
            <a href="ver_notificaciones.php">Notificaciones</a>
            <?php if (isAdmin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <?php if ($mensaje): ?>
            <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <?php if (empty($trabajos)): ?>
            <div class="empty-state">
                <h2>No has publicado ningún trabajo</h2>
                <p>Comienza publicando tu primera oferta de trabajo</p>
                <a href="publicar_trabajo.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; font-weight: 600;">
                    Publicar Trabajo
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($trabajos as $trabajo): ?>
                <div class="trabajo-card">
                    <div class="trabajo-header">
                        <div>
                            <h3><?php echo htmlspecialchars($trabajo['titulo']); ?></h3>
                            <div class="trabajo-meta">
                                Publicado el <?php echo date('d/m/Y H:i', strtotime($trabajo['fecha_publicacion'])); ?>
                            </div>
                        </div>
                        <span class="badge badge-<?php 
                            echo $trabajo['estado'] === 'aprobado' ? 'success' : 
                                ($trabajo['estado'] === 'pendiente' ? 'warning' : 'danger'); 
                        ?>">
                            <?php 
                                $estados = [
                                    'pendiente' => '⏳ Pendiente',
                                    'aprobado' => '✓ Aprobado',
                                    'rechazado' => '✗ Rechazado'
                                ];
                                echo $estados[$trabajo['estado']] ?? $trabajo['estado'];
                            ?>
                        </span>
                    </div>
                    
                    <div class="stats">
                        <div class="stat-item">
                            👥 <strong><?php echo $trabajo['num_postulaciones']; ?></strong> postulación(es) total
                        </div>
                        <?php if ($trabajo['pendientes'] > 0): ?>
                            <div class="stat-item" style="color: #f39c12;">
                                ⚠️ <strong><?php echo $trabajo['pendientes']; ?></strong> pendiente(s) de revisar
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($trabajo['estado'] === 'aprobado' && $trabajo['num_postulaciones'] > 0): ?>
                        <button class="toggle-candidatos" onclick="toggleCandidatos(<?php echo $trabajo['id']; ?>)">
                            Ver Candidatos
                        </button>
                        
                        <div id="candidatos-<?php echo $trabajo['id']; ?>" class="candidatos-list">
                            <?php
                            // Obtener postulaciones para este trabajo
                            $stmt = $db->prepare("
                                SELECT p.*, u.nombre as nombre_candidato, u.email as email_candidato
                                FROM postulaciones p
                                JOIN usuarios u ON u.id = p.id_candidato
                                WHERE p.id_trabajo = ?
                                ORDER BY p.fecha_postulacion DESC
                            ");
                            $stmt->execute([$trabajo['id']]);
                            $postulaciones = $stmt->fetchAll();
                            ?>
                            
                            <div class="postulaciones-section">
                                <h4>
                                    👥 Candidatos (<?php echo count($postulaciones); ?>)
                                </h4>
                                
                                <?php foreach ($postulaciones as $postulacion): ?>
                                    <div class="candidato-card">
                                        <div class="candidato-header">
                                            <div class="candidato-info">
                                                <h5><?php echo htmlspecialchars($postulacion['nombre_candidato']); ?></h5>
                                                <p>
                                                    <?php echo htmlspecialchars($postulacion['email_candidato']); ?> •
                                                    Postulado el <?php echo date('d/m/Y H:i', strtotime($postulacion['fecha_postulacion'])); ?>
                                                </p>
                                            </div>
                                            <span class="badge badge-<?php 
                                                echo $postulacion['estado'] === 'aceptado' ? 'success' : 
                                                    ($postulacion['estado'] === 'pendiente' ? 'info' : 'danger'); 
                                            ?>">
                                                <?php 
                                                    $estados = [
                                                        'pendiente' => 'Pendiente',
                                                        'aceptado' => '✓ Aceptado',
                                                        'rechazado' => '✗ Rechazado'
                                                    ];
                                                    echo $estados[$postulacion['estado']] ?? $postulacion['estado'];
                                                ?>
                                            </span>
                                        </div>
                                        
                                        <div class="candidato-mensaje">
                                            <strong>Mensaje del candidato:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($postulacion['mensaje'])); ?>
                                        </div>
                                        
                                        <?php if ($postulacion['estado'] === 'pendiente'): ?>
                                            <div class="candidato-actions">
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="id_postulacion" value="<?php echo $postulacion['id']; ?>">
                                                    <input type="hidden" name="accion" value="aceptar">
                                                    <button type="submit" class="btn btn-success" 
                                                            onclick="return confirm('¿Aceptar a este candidato?')">
                                                        ✓ Aceptar
                                                    </button>
                                                </form>
                                                
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="id_postulacion" value="<?php echo $postulacion['id']; ?>">
                                                    <input type="hidden" name="accion" value="rechazar">
                                                    <button type="submit" class="btn btn-danger" 
                                                            onclick="return confirm('¿Rechazar a este candidato?')">
                                                        ✗ Rechazar
                                                    </button>
                                                </form>
                                            </div>
                                        <?php elseif ($postulacion['fecha_respuesta']): ?>
                                            <p style="color: #666; font-size: 13px; margin-top: 10px;">
                                                Respondido el <?php echo date('d/m/Y H:i', strtotime($postulacion['fecha_respuesta'])); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <script>
        function toggleCandidatos(id) {
            const element = document.getElementById('candidatos-' + id);
            element.classList.toggle('active');
        }
    </script>
</body>
</html>
