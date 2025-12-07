<?php
require_once 'config.php';
requireLogin();

$db = getDB();

// Obtener las postulaciones del usuario
$stmt = $db->prepare("
    SELECT p.*, t.titulo, t.ubicacion, t.salario, t.tipo, u.nombre as nombre_publicador
    FROM postulaciones p
    JOIN trabajos t ON t.id = p.id_trabajo
    JOIN usuarios u ON u.id = t.id_usuario
    WHERE p.id_candidato = ?
    ORDER BY p.fecha_postulacion DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$postulaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Postulaciones - Tablón de Trabajos</title>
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
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .postulacion-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .postulacion-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
        }
        
        .postulacion-card.pendiente::before {
            background: #f39c12;
        }
        
        .postulacion-card.aceptado::before {
            background: #4caf50;
        }
        
        .postulacion-card.rechazado::before {
            background: #f44336;
        }
        
        .postulacion-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        
        .postulacion-header h3 {
            color: #333;
            margin-bottom: 8px;
        }
        
        .postulacion-meta {
            font-size: 13px;
            color: #666;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-aceptado {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-rechazado {
            background: #f8d7da;
            color: #721c24;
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
        
        .mi-mensaje {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            border-left: 3px solid #667eea;
        }
        
        .mi-mensaje strong {
            display: block;
            color: #333;
            margin-bottom: 8px;
        }
        
        .mi-mensaje p {
            color: #555;
            line-height: 1.6;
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
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            background: none;
            border: none;
            font-size: 15px;
            font-weight: 600;
        }
        
        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .count {
            display: inline-block;
            background: #667eea;
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📬 Mis Postulaciones</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="publicar_trabajo.php">+ Publicar</a>
            <a href="mis_trabajos.php">Mis Trabajos</a>
            <a href="ver_notificaciones.php">Notificaciones</a>
            <?php if (isAdmin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <?php if (empty($postulaciones)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h2>No tienes postulaciones</h2>
                <p>Explora el tablón de trabajos y postúlate a las ofertas que te interesen</p>
                <a href="index.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; font-weight: 600;">
                    Ver Trabajos Disponibles
                </a>
            </div>
        <?php else: ?>
            <?php
            $pendientes = array_filter($postulaciones, fn($p) => $p['estado'] === 'pendiente');
            $aceptadas = array_filter($postulaciones, fn($p) => $p['estado'] === 'aceptado');
            $rechazadas = array_filter($postulaciones, fn($p) => $p['estado'] === 'rechazado');
            ?>
            
            <div class="tabs">
                <button class="tab active" onclick="showTab('todas')">
                    Todas <span class="count"><?php echo count($postulaciones); ?></span>
                </button>
                <button class="tab" onclick="showTab('pendientes')">
                    Pendientes <span class="count"><?php echo count($pendientes); ?></span>
                </button>
                <button class="tab" onclick="showTab('aceptadas')">
                    Aceptadas <span class="count"><?php echo count($aceptadas); ?></span>
                </button>
                <button class="tab" onclick="showTab('rechazadas')">
                    Rechazadas <span class="count"><?php echo count($rechazadas); ?></span>
                </button>
            </div>
            
            <div id="todas" class="tab-content active">
                <?php foreach ($postulaciones as $post): ?>
                    <?php include 'postulacion_card.php'; ?>
                <?php endforeach; ?>
            </div>
            
            <div id="pendientes" class="tab-content">
                <?php if (empty($pendientes)): ?>
                    <p style="text-align: center; color: #999; padding: 40px;">No hay postulaciones pendientes</p>
                <?php else: ?>
                    <?php foreach ($pendientes as $post): ?>
                        <?php include 'postulacion_card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div id="aceptadas" class="tab-content">
                <?php if (empty($aceptadas)): ?>
                    <p style="text-align: center; color: #999; padding: 40px;">No hay postulaciones aceptadas</p>
                <?php else: ?>
                    <?php foreach ($aceptadas as $post): ?>
                        <?php include 'postulacion_card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div id="rechazadas" class="tab-content">
                <?php if (empty($rechazadas)): ?>
                    <p style="text-align: center; color: #999; padding: 40px;">No hay postulaciones rechazadas</p>
                <?php else: ?>
                    <?php foreach ($rechazadas as $post): ?>
                        <?php include 'postulacion_card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));
            
            document.querySelector(`[onclick="showTab('${tabName}')"]`).classList.add('active');
            document.getElementById(tabName).classList.add('active');
        }
    </script>
</body>
</html>
