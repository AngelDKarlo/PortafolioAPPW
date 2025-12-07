<?php
require_once 'config.php';
requireLogin();

$db = getDB();

// Obtener trabajos aprobados con información del publicador
$filtro_tipo = $_GET['tipo'] ?? '';
$busqueda = $_GET['busqueda'] ?? '';

$sql = "
    SELECT t.*, u.nombre as nombre_publicador,
    (SELECT COUNT(*) FROM postulaciones WHERE id_trabajo = t.id) as num_postulaciones,
    (SELECT COUNT(*) FROM postulaciones WHERE id_trabajo = t.id AND id_candidato = ?) as ya_postulado
    FROM trabajos t
    JOIN usuarios u ON u.id = t.id_usuario
    WHERE t.estado = 'aprobado'
";

$params = [$_SESSION['usuario_id']];

if ($filtro_tipo) {
    $sql .= " AND t.tipo = ?";
    $params[] = $filtro_tipo;
}

if ($busqueda) {
    $sql .= " AND (t.titulo LIKE ? OR t.descripcion LIKE ? OR t.ubicacion LIKE ?)";
    $busqueda_param = "%{$busqueda}%";
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
    $params[] = $busqueda_param;
}

$sql .= " ORDER BY t.fecha_publicacion DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$trabajos = $stmt->fetchAll();

// Contar notificaciones no leídas
require_once 'notificaciones.php';
$notificaciones_no_leidas = contarNotificacionesNoLeidas($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablón de Trabajos</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar nav a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
            position: relative;
        }
        
        .navbar nav a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .badge-notif {
            position: absolute;
            top: 2px;
            right: 2px;
            background: #ff4444;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            font-weight: bold;
        }
        
        .user-info {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .search-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            flex: 1;
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .filter-select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }
        
        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: transform 0.2s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        
        .trabajos-grid {
            display: grid;
            gap: 20px;
        }
        
        .trabajo-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        
        .trabajo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .trabajo-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        
        .trabajo-header h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 8px;
        }
        
        .trabajo-meta {
            font-size: 13px;
            color: #666;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .trabajo-descripcion {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-primary {
            background: #cce5ff;
            color: #004085;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .trabajo-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .postulaciones-count {
            color: #666;
            font-size: 14px;
        }
        
        .btn-postular {
            padding: 8px 20px;
            background: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-postular:hover {
            background: #45a049;
        }
        
        .btn-postular:disabled {
            background: #ccc;
            cursor: not-allowed;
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
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
            }
            
            .navbar nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .header-section {
                flex-direction: column;
            }
            
            .search-filters {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>💼 Tablón de Trabajos</h1>
        <nav>
            <span class="user-info">👤 <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
            <a href="publicar_trabajo.php">+ Publicar</a>
            <a href="mis_trabajos.php">Mis Trabajos</a>
            <a href="mis_postulaciones.php">Mis Postulaciones</a>
            <a href="ver_notificaciones.php" style="position: relative;">
                🔔 Notificaciones
                <?php if ($notificaciones_no_leidas > 0): ?>
                    <span class="badge-notif"><?php echo $notificaciones_no_leidas; ?></span>
                <?php endif; ?>
            </a>
            <?php if (isAdmin()): ?>
                <a href="admin.php">🛡️ Admin</a>
            <?php endif; ?>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="header-section">
            <form method="GET" class="search-filters" style="margin: 0;">
                <input type="text" name="busqueda" class="search-box" 
                       placeholder="Buscar por título, descripción o ubicación..."
                       value="<?php echo htmlspecialchars($busqueda); ?>">
                
                <select name="tipo" class="filter-select" onchange="this.form.submit()">
                    <option value="">Todos los tipos</option>
                    <option value="tiempo_completo" <?php echo $filtro_tipo === 'tiempo_completo' ? 'selected' : ''; ?>>
                        Tiempo Completo
                    </option>
                    <option value="medio_tiempo" <?php echo $filtro_tipo === 'medio_tiempo' ? 'selected' : ''; ?>>
                        Medio Tiempo
                    </option>
                    <option value="freelance" <?php echo $filtro_tipo === 'freelance' ? 'selected' : ''; ?>>
                        Freelance
                    </option>
                    <option value="practicas" <?php echo $filtro_tipo === 'practicas' ? 'selected' : ''; ?>>
                        Prácticas
                    </option>
                </select>
                
                <button type="submit" class="btn-primary">Buscar</button>
            </form>
        </div>
        
        <div class="trabajos-grid">
            <?php if (empty($trabajos)): ?>
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h2>No se encontraron trabajos</h2>
                    <p>No hay trabajos disponibles con los filtros seleccionados</p>
                </div>
            <?php else: ?>
                <?php foreach ($trabajos as $trabajo): ?>
                    <div class="trabajo-card" onclick="window.location='ver_trabajo.php?id=<?php echo $trabajo['id']; ?>'">
                        <div class="trabajo-header">
                            <div style="flex: 1;">
                                <h3><?php echo htmlspecialchars($trabajo['titulo']); ?></h3>
                                <div class="trabajo-meta">
                                    <span>📤 Por: <?php echo htmlspecialchars($trabajo['nombre_publicador']); ?></span>
                                    <span>📅 <?php echo date('d/m/Y', strtotime($trabajo['fecha_publicacion'])); ?></span>
                                </div>
                            </div>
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
                        
                        <div class="trabajo-descripcion">
                            <?php echo nl2br(htmlspecialchars($trabajo['descripcion'])); ?>
                        </div>
                        
                        <div class="trabajo-info">
                            <?php if ($trabajo['ubicacion']): ?>
                                <div class="info-item">
                                    📍 <?php echo htmlspecialchars($trabajo['ubicacion']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($trabajo['salario']): ?>
                                <div class="info-item">
                                    💰 <?php echo htmlspecialchars($trabajo['salario']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="trabajo-footer">
                            <div class="postulaciones-count">
                                👥 <?php echo $trabajo['num_postulaciones']; ?> postulación(es)
                            </div>
                            
                            <?php if ($trabajo['ya_postulado'] > 0): ?>
                                <span class="badge badge-success">✓ Ya te postulaste</span>
                            <?php elseif ($trabajo['id_usuario'] == $_SESSION['usuario_id']): ?>
                                <span class="badge badge-warning">Tu publicación</span>
                            <?php else: ?>
                                <a href="ver_trabajo.php?id=<?php echo $trabajo['id']; ?>" 
                                   class="btn-postular" onclick="event.stopPropagation()">
                                    Postularme
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
