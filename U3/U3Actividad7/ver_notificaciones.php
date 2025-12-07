<?php
require_once 'config.php';
require_once 'notificaciones.php';
requireLogin();

// Marcar notificación como leída
if (isset($_GET['marcar']) && $_GET['marcar']) {
    marcarNotificacionLeida($_GET['marcar'], $_SESSION['usuario_id']);
    header('Location: ver_notificaciones.php');
    exit;
}

// Marcar todas como leídas
if (isset($_POST['marcar_todas'])) {
    marcarTodasLeidas($_SESSION['usuario_id']);
    header('Location: ver_notificaciones.php');
    exit;
}

// Obtener notificaciones
$notificaciones = obtenerNotificaciones($_SESSION['usuario_id']);
$no_leidas = contarNotificacionesNoLeidas($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones - Tablón de Trabajos</title>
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
        
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .header-section h2 {
            color: #333;
        }
        
        .btn-marcar-todas {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn-marcar-todas:hover {
            background: #5568d3;
        }
        
        .notificacion {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 15px;
            align-items: start;
            transition: transform 0.2s;
            position: relative;
            border-left: 4px solid transparent;
        }
        
        .notificacion:hover {
            transform: translateX(5px);
        }
        
        .notificacion.no-leida {
            border-left-color: #667eea;
            background: #f0f4ff;
        }
        
        .notificacion-icon {
            font-size: 32px;
            flex-shrink: 0;
        }
        
        .notificacion-content {
            flex: 1;
        }
        
        .notificacion-tipo {
            font-size: 12px;
            color: #667eea;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .notificacion-mensaje {
            color: #333;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        
        .notificacion-fecha {
            font-size: 13px;
            color: #999;
        }
        
        .notificacion-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 10px;
            height: 10px;
            background: #667eea;
            border-radius: 50%;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .stats-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🔔 Notificaciones</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="mis_trabajos.php">Mis Trabajos</a>
            <a href="mis_postulaciones.php">Mis Postulaciones</a>
            <?php if (isAdmin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="stats-bar">
            <div class="stat">
                <span class="stat-number"><?php echo count($notificaciones); ?></span>
                <span class="stat-label">Total</span>
            </div>
            <div class="stat">
                <span class="stat-number"><?php echo $no_leidas; ?></span>
                <span class="stat-label">No leídas</span>
            </div>
        </div>
        
        <div class="header-section">
            <h2>Todas las notificaciones</h2>
            <?php if ($no_leidas > 0): ?>
                <form method="POST" style="margin: 0;">
                    <button type="submit" name="marcar_todas" class="btn-marcar-todas">
                        Marcar todas como leídas
                    </button>
                </form>
            <?php endif; ?>
        </div>
        
        <?php if (empty($notificaciones)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <h2>No tienes notificaciones</h2>
                <p>Aquí aparecerán las actualizaciones sobre tus trabajos y postulaciones</p>
            </div>
        <?php else: ?>
            <?php foreach ($notificaciones as $notif): ?>
                <div class="notificacion <?php echo !$notif['leida'] ? 'no-leida' : ''; ?>">
                    <div class="notificacion-icon">
                        <?php
                            $iconos = [
                                'nueva_postulacion' => '👤',
                                'trabajo_aprobado' => '✅',
                                'trabajo_rechazado' => '❌',
                                'postulacion_aceptada' => '🎉',
                                'postulacion_rechazada' => '📋'
                            ];
                            echo $iconos[$notif['tipo']] ?? '📬';
                        ?>
                    </div>
                    
                    <div class="notificacion-content">
                        <div class="notificacion-tipo">
                            <?php
                                $tipos = [
                                    'nueva_postulacion' => 'Nueva Postulación',
                                    'trabajo_aprobado' => 'Trabajo Aprobado',
                                    'trabajo_rechazado' => 'Trabajo Rechazado',
                                    'postulacion_aceptada' => 'Postulación Aceptada',
                                    'postulacion_rechazada' => 'Postulación Rechazada'
                                ];
                                echo $tipos[$notif['tipo']] ?? $notif['tipo'];
                            ?>
                        </div>
                        
                        <div class="notificacion-mensaje">
                            <?php echo htmlspecialchars($notif['mensaje']); ?>
                        </div>
                        
                        <div class="notificacion-fecha">
                            <?php
                                $fecha = strtotime($notif['fecha_creacion']);
                                $ahora = time();
                                $diff = $ahora - $fecha;
                                
                                if ($diff < 60) {
                                    echo 'Hace unos segundos';
                                } elseif ($diff < 3600) {
                                    $minutos = floor($diff / 60);
                                    echo "Hace $minutos minuto" . ($minutos > 1 ? 's' : '');
                                } elseif ($diff < 86400) {
                                    $horas = floor($diff / 3600);
                                    echo "Hace $horas hora" . ($horas > 1 ? 's' : '');
                                } else {
                                    echo date('d/m/Y H:i', $fecha);
                                }
                            ?>
                        </div>
                    </div>
                    
                    <?php if (!$notif['leida']): ?>
                        <div class="notificacion-badge"></div>
                        <a href="?marcar=<?php echo $notif['id']; ?>" 
                           style="position: absolute; bottom: 15px; right: 15px; font-size: 12px; color: #667eea; text-decoration: none;">
                            Marcar como leída
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
