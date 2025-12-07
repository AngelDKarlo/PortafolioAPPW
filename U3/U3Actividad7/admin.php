<?php
require_once 'config.php';
require_once 'notificaciones.php';

requireAdmin();

$db = getDB();

// Procesar aprobación o rechazo de trabajos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_trabajo = $_POST['id_trabajo'] ?? 0;
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'aprobar') {
        $stmt = $db->prepare("UPDATE trabajos SET estado = 'aprobado', fecha_aprobacion = NOW() WHERE id = ?");
        if ($stmt->execute([$id_trabajo])) {
            notificarTrabajoAprobado($id_trabajo);
            $mensaje = 'Trabajo aprobado exitosamente';
        }
    } elseif ($accion === 'rechazar') {
        $stmt = $db->prepare("UPDATE trabajos SET estado = 'rechazado', fecha_aprobacion = NOW() WHERE id = ?");
        if ($stmt->execute([$id_trabajo])) {
            notificarTrabajoRechazado($id_trabajo);
            $mensaje = 'Trabajo rechazado';
        }
    }
}

// Obtener estadísticas
$stmt = $db->query("SELECT COUNT(*) as total FROM trabajos WHERE estado = 'pendiente'");
$trabajos_pendientes = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM trabajos WHERE estado = 'aprobado'");
$trabajos_aprobados = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
$total_usuarios = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM postulaciones");
$total_postulaciones = $stmt->fetch()['total'];

// Obtener trabajos pendientes
$stmt = $db->prepare("
    SELECT t.*, u.nombre as nombre_usuario, u.email as email_usuario
    FROM trabajos t
    JOIN usuarios u ON u.id = t.id_usuario
    WHERE t.estado = 'pendiente'
    ORDER BY t.fecha_publicacion DESC
");
$stmt->execute();
$trabajos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Tablón de Trabajos</title>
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
        }
        
        .section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }
        
        .trabajo-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s;
        }
        
        .trabajo-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .trabajo-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        
        .trabajo-header h3 {
            color: #333;
            margin-bottom: 5px;
        }
        
        .trabajo-meta {
            font-size: 13px;
            color: #666;
        }
        
        .trabajo-descripcion {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .trabajo-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            color: #666;
        }
        
        .info-item strong {
            margin-right: 5px;
            color: #333;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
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
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛡️ Panel de Administración</h1>
        <nav>
            <a href="index.php">Tablón</a>
            <a href="ver_notificaciones.php">Notificaciones</a>
            <a href="logout.php">Cerrar Sesión</a>
        </nav>
    </div>
    
    <div class="container">
        <?php if (isset($mensaje)): ?>
            <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Trabajos Pendientes</h3>
                <div class="number"><?php echo $trabajos_pendientes; ?></div>
            </div>
            <div class="stat-card">
                <h3>Trabajos Aprobados</h3>
                <div class="number"><?php echo $trabajos_aprobados; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Usuarios</h3>
                <div class="number"><?php echo $total_usuarios; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Postulaciones</h3>
                <div class="number"><?php echo $total_postulaciones; ?></div>
            </div>
        </div>
        
        <div class="section">
            <h2>Trabajos Pendientes de Aprobación</h2>
            
            <?php if (empty($trabajos)): ?>
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p>No hay trabajos pendientes de aprobación</p>
                </div>
            <?php else: ?>
                <?php foreach ($trabajos as $trabajo): ?>
                    <div class="trabajo-card">
                        <div class="trabajo-header">
                            <div>
                                <h3><?php echo htmlspecialchars($trabajo['titulo']); ?></h3>
                                <div class="trabajo-meta">
                                    Publicado por: <?php echo htmlspecialchars($trabajo['nombre_usuario']); ?> 
                                    (<?php echo htmlspecialchars($trabajo['email_usuario']); ?>) •
                                    <?php echo date('d/m/Y H:i', strtotime($trabajo['fecha_publicacion'])); ?>
                                </div>
                            </div>
                            <span class="badge badge-warning">PENDIENTE</span>
                        </div>
                        
                        <div class="trabajo-descripcion">
                            <?php echo nl2br(htmlspecialchars($trabajo['descripcion'])); ?>
                        </div>
                        
                        <div class="trabajo-info">
                            <?php if ($trabajo['ubicacion']): ?>
                                <div class="info-item">
                                    <strong>📍</strong> <?php echo htmlspecialchars($trabajo['ubicacion']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($trabajo['salario']): ?>
                                <div class="info-item">
                                    <strong>💰</strong> <?php echo htmlspecialchars($trabajo['salario']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="info-item">
                                <strong>⏰</strong> 
                                <?php
                                    $tipos = [
                                        'tiempo_completo' => 'Tiempo Completo',
                                        'medio_tiempo' => 'Medio Tiempo',
                                        'freelance' => 'Freelance',
                                        'practicas' => 'Prácticas'
                                    ];
                                    echo $tipos[$trabajo['tipo']] ?? $trabajo['tipo'];
                                ?>
                            </div>
                        </div>
                        
                        <div class="actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id_trabajo" value="<?php echo $trabajo['id']; ?>">
                                <input type="hidden" name="accion" value="aprobar">
                                <button type="submit" class="btn btn-success" onclick="return confirm('¿Aprobar este trabajo?')">
                                    ✓ Aprobar
                                </button>
                            </form>
                            
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id_trabajo" value="<?php echo $trabajo['id']; ?>">
                                <input type="hidden" name="accion" value="rechazar">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Rechazar este trabajo?')">
                                    ✗ Rechazar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
