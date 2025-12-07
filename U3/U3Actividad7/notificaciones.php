<?php
require_once 'config.php';

// Función para crear una notificación en la base de datos
function crearNotificacion($id_usuario, $tipo, $mensaje, $id_referencia = null) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO notificaciones (id_usuario, tipo, mensaje, id_referencia) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$id_usuario, $tipo, $mensaje, $id_referencia]);
}

// Función para enviar email (opcional)
function enviarEmail($destinatario, $asunto, $mensaje) {
    if (!ENABLE_EMAIL_NOTIFICATIONS) {
        return true; // Si el email está desactivado, retornar true
    }
    
    // Verificar si PHPMailer está disponible
    if (!file_exists('phpmailer/PHPMailer.php')) {
        return false;
    }
    
    require_once 'phpmailer/PHPMailer.php';
    require_once 'phpmailer/SMTP.php';
    require_once 'phpmailer/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Remitente y destinatario
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($destinatario);
        
        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $mensaje;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error al enviar email: {$mail->ErrorInfo}");
        return false;
    }
}

// Función para obtener el email de un usuario
function obtenerEmailUsuario($id_usuario) {
    $db = getDB();
    $stmt = $db->prepare("SELECT email FROM usuarios WHERE id = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();
    return $usuario ? $usuario['email'] : null;
}

// Notificación: Nueva postulación recibida
function notificarNuevaPostulacion($id_trabajo, $id_candidato) {
    $db = getDB();
    
    // Obtener información del trabajo y del publicador
    $stmt = $db->prepare("
        SELECT t.id_usuario as id_publicador, t.titulo, u.nombre as nombre_candidato
        FROM trabajos t
        JOIN usuarios u ON u.id = ?
        WHERE t.id = ?
    ");
    $stmt->execute([$id_candidato, $id_trabajo]);
    $info = $stmt->fetch();
    
    if ($info) {
        $mensaje = "¡Nueva postulación! {$info['nombre_candidato']} se ha postulado a tu trabajo '{$info['titulo']}'";
        crearNotificacion($info['id_publicador'], 'nueva_postulacion', $mensaje, $id_trabajo);
        
        // Enviar email
        $email = obtenerEmailUsuario($info['id_publicador']);
        if ($email) {
            $asunto = "Nueva postulación - {$info['titulo']}";
            $mensaje_email = "
                <h2>Nueva postulación recibida</h2>
                <p>{$info['nombre_candidato']} se ha postulado a tu trabajo: <strong>{$info['titulo']}</strong></p>
                <p>Ingresa a tu panel para revisar la postulación.</p>
                <p><a href='" . SITE_URL . "/mis_trabajos.php'>Ver mis trabajos</a></p>
            ";
            enviarEmail($email, $asunto, $mensaje_email);
        }
    }
}

// Notificación: Trabajo aprobado
function notificarTrabajoAprobado($id_trabajo) {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT t.id_usuario, t.titulo
        FROM trabajos t
        WHERE t.id = ?
    ");
    $stmt->execute([$id_trabajo]);
    $info = $stmt->fetch();
    
    if ($info) {
        $mensaje = "¡Felicidades! Tu trabajo '{$info['titulo']}' ha sido aprobado y ya está publicado";
        crearNotificacion($info['id_usuario'], 'trabajo_aprobado', $mensaje, $id_trabajo);
        
        // Enviar email
        $email = obtenerEmailUsuario($info['id_usuario']);
        if ($email) {
            $asunto = "Trabajo aprobado - {$info['titulo']}";
            $mensaje_email = "
                <h2>Trabajo aprobado</h2>
                <p>Tu trabajo <strong>{$info['titulo']}</strong> ha sido aprobado por un administrador y ya está visible en el tablón.</p>
                <p><a href='" . SITE_URL . "/index.php'>Ver tablón de trabajos</a></p>
            ";
            enviarEmail($email, $asunto, $mensaje_email);
        }
    }
}

// Notificación: Trabajo rechazado
function notificarTrabajoRechazado($id_trabajo) {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT t.id_usuario, t.titulo
        FROM trabajos t
        WHERE t.id = ?
    ");
    $stmt->execute([$id_trabajo]);
    $info = $stmt->fetch();
    
    if ($info) {
        $mensaje = "Tu trabajo '{$info['titulo']}' no fue aprobado. Por favor revisa las políticas de publicación";
        crearNotificacion($info['id_usuario'], 'trabajo_rechazado', $mensaje, $id_trabajo);
        
        // Enviar email
        $email = obtenerEmailUsuario($info['id_usuario']);
        if ($email) {
            $asunto = "Trabajo no aprobado - {$info['titulo']}";
            $mensaje_email = "
                <h2>Trabajo no aprobado</h2>
                <p>Lamentablemente, tu trabajo <strong>{$info['titulo']}</strong> no ha sido aprobado.</p>
                <p>Por favor revisa las políticas de publicación e intenta nuevamente.</p>
            ";
            enviarEmail($email, $asunto, $mensaje_email);
        }
    }
}

// Notificación: Postulación aceptada
function notificarPostulacionAceptada($id_postulacion) {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT p.id_candidato, t.titulo, u.nombre as nombre_publicador
        FROM postulaciones p
        JOIN trabajos t ON t.id = p.id_trabajo
        JOIN usuarios u ON u.id = t.id_usuario
        WHERE p.id = ?
    ");
    $stmt->execute([$id_postulacion]);
    $info = $stmt->fetch();
    
    if ($info) {
        $mensaje = "¡Felicidades! Tu postulación al trabajo '{$info['titulo']}' ha sido aceptada";
        crearNotificacion($info['id_candidato'], 'postulacion_aceptada', $mensaje, $id_postulacion);
        
        // Enviar email
        $email = obtenerEmailUsuario($info['id_candidato']);
        if ($email) {
            $asunto = "¡Postulación aceptada! - {$info['titulo']}";
            $mensaje_email = "
                <h2>¡Felicidades!</h2>
                <p>Tu postulación al trabajo <strong>{$info['titulo']}</strong> ha sido aceptada.</p>
                <p>{$info['nombre_publicador']} está interesado en tu perfil. Pronto recibirás más información.</p>
                <p><a href='" . SITE_URL . "/mis_postulaciones.php'>Ver mis postulaciones</a></p>
            ";
            enviarEmail($email, $asunto, $mensaje_email);
        }
    }
}

// Notificación: Postulación rechazada
function notificarPostulacionRechazada($id_postulacion) {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT p.id_candidato, t.titulo
        FROM postulaciones p
        JOIN trabajos t ON t.id = p.id_trabajo
        WHERE p.id = ?
    ");
    $stmt->execute([$id_postulacion]);
    $info = $stmt->fetch();
    
    if ($info) {
        $mensaje = "Tu postulación al trabajo '{$info['titulo']}' no fue aceptada esta vez";
        crearNotificacion($info['id_candidato'], 'postulacion_rechazada', $mensaje, $id_postulacion);
        
        // Enviar email
        $email = obtenerEmailUsuario($info['id_candidato']);
        if ($email) {
            $asunto = "Postulación - {$info['titulo']}";
            $mensaje_email = "
                <h2>Actualización de postulación</h2>
                <p>Lamentablemente, tu postulación al trabajo <strong>{$info['titulo']}</strong> no fue seleccionada en esta ocasión.</p>
                <p>Te invitamos a seguir explorando otras oportunidades en nuestro tablón.</p>
                <p><a href='" . SITE_URL . "/index.php'>Ver trabajos disponibles</a></p>
            ";
            enviarEmail($email, $asunto, $mensaje_email);
        }
    }
}

// Función para obtener notificaciones de un usuario
function obtenerNotificaciones($id_usuario, $solo_no_leidas = false) {
    $db = getDB();
    $sql = "SELECT * FROM notificaciones WHERE id_usuario = ?";
    if ($solo_no_leidas) {
        $sql .= " AND leida = 0";
    }
    $sql .= " ORDER BY fecha_creacion DESC LIMIT 50";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_usuario]);
    return $stmt->fetchAll();
}

// Función para contar notificaciones no leídas
function contarNotificacionesNoLeidas($id_usuario) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM notificaciones WHERE id_usuario = ? AND leida = 0");
    $stmt->execute([$id_usuario]);
    $result = $stmt->fetch();
    return $result['total'];
}

// Función para marcar notificación como leída
function marcarNotificacionLeida($id_notificacion, $id_usuario) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE notificaciones SET leida = 1 WHERE id = ? AND id_usuario = ?");
    return $stmt->execute([$id_notificacion, $id_usuario]);
}

// Función para marcar todas las notificaciones como leídas
function marcarTodasLeidas($id_usuario) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE notificaciones SET leida = 1 WHERE id_usuario = ?");
    return $stmt->execute([$id_usuario]);
}
?>
