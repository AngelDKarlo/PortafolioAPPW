<?php
require_once 'config.php';
requireLogin();

$db = getDB();
$mensaje = '';
$error = '';

// Procesar formulario de publicación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $ubicacion = trim($_POST['ubicacion'] ?? '');
    $salario = trim($_POST['salario'] ?? '');
    $tipo = $_POST['tipo'] ?? 'tiempo_completo';
    
    if (empty($titulo) || empty($descripcion)) {
        $error = 'El título y la descripción son obligatorios';
    } else {
        $stmt = $db->prepare("
            INSERT INTO trabajos (titulo, descripcion, ubicacion, salario, tipo, id_usuario, estado)
            VALUES (?, ?, ?, ?, ?, ?, 'pendiente')
        ");
        
        if ($stmt->execute([$titulo, $descripcion, $ubicacion, $salario, $tipo, $_SESSION['usuario_id']])) {
            $mensaje = 'Trabajo publicado exitosamente. Está pendiente de aprobación por un administrador.';
            // Limpiar formulario
            $_POST = [];
        } else {
            $error = 'Error al publicar el trabajo';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Trabajo - Tablón de Trabajos</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        .form-card h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .form-card p {
            color: #666;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #333;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            transition: border 0.3s;
        }
        
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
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
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .info-box ul {
            margin-left: 20px;
            color: #555;
        }
        
        .info-box li {
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📝 Publicar Trabajo</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="mis_trabajos.php">Mis Trabajos</a>
            <a href="mis_postulaciones.php">Mis Postulaciones</a>
            <a href="ver_notificaciones.php">Notificaciones</a>
            <?php if (isAdmin()): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Salir</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="form-card">
            <h2>Publicar Nueva Oferta de Trabajo</h2>
            <p>Complete el formulario para publicar una nueva oferta. Será revisada por un administrador.</p>
            
            <div class="info-box">
                <h3>ℹ️ Información importante</h3>
                <ul>
                    <li>Tu trabajo será revisado por un administrador antes de ser publicado</li>
                    <li>Recibirás una notificación cuando sea aprobado o rechazado</li>
                    <li>Te notificaremos cuando alguien se postule a tu oferta</li>
                    <li>Podrás gestionar los candidatos desde "Mis Trabajos"</li>
                </ul>
            </div>
            
            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Título del trabajo *</label>
                    <input type="text" name="titulo" required 
                           placeholder="Ej: Desarrollador Web Full Stack"
                           value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Descripción *</label>
                    <textarea name="descripcion" required 
                              placeholder="Describe el trabajo, requisitos, responsabilidades, beneficios, etc."><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Ubicación</label>
                        <input type="text" name="ubicacion" 
                               placeholder="Ej: Ciudad de México, Remoto"
                               value="<?php echo htmlspecialchars($_POST['ubicacion'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Salario</label>
                        <input type="text" name="salario" 
                               placeholder="Ej: $15,000 - $20,000 MXN"
                               value="<?php echo htmlspecialchars($_POST['salario'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Tipo de trabajo</label>
                    <select name="tipo">
                        <option value="tiempo_completo" <?php echo ($_POST['tipo'] ?? '') === 'tiempo_completo' ? 'selected' : ''; ?>>
                            Tiempo Completo
                        </option>
                        <option value="medio_tiempo" <?php echo ($_POST['tipo'] ?? '') === 'medio_tiempo' ? 'selected' : ''; ?>>
                            Medio Tiempo
                        </option>
                        <option value="freelance" <?php echo ($_POST['tipo'] ?? '') === 'freelance' ? 'selected' : ''; ?>>
                            Freelance
                        </option>
                        <option value="practicas" <?php echo ($_POST['tipo'] ?? '') === 'practicas' ? 'selected' : ''; ?>>
                            Prácticas
                        </option>
                    </select>
                </div>
                
                <button type="submit">Publicar Trabajo</button>
            </form>
        </div>
    </div>
</body>
</html>
