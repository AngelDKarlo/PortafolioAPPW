# Instalación de PHPMailer para Notificaciones por Email

## Método 1: Descarga Manual (Más Simple)

1. **Descargar PHPMailer:**
   - Ve a: https://github.com/PHPMailer/PHPMailer/releases
   - Descarga la última versión (archivo .zip)
   - O descarga directamente: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip

2. **Extraer archivos:**
   - Extrae el archivo ZIP
   - Dentro encontrarás una carpeta `src`

3. **Copiar archivos necesarios:**
   - Crea una carpeta llamada `phpmailer` en: `/opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7/`
   - Copia estos 3 archivos de la carpeta `src` a `phpmailer/`:
     * PHPMailer.php
     * SMTP.php
     * Exception.php

4. **Estructura final:**
   ```
   U3Actividad7/
   ├── phpmailer/
   │   ├── PHPMailer.php
   │   ├── SMTP.php
   │   └── Exception.php
   ├── config.php
   ├── index.php
   └── ...
   ```

## Método 2: Con Composer (Avanzado)

```bash
cd /opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7
composer require phpmailer/phpmailer
```

**Si usas este método**, modifica `notificaciones.php` línea 17:
```php
// Cambiar las 3 líneas de require_once por:
require_once 'vendor/autoload.php';
```

## Configuración de Gmail

### Paso 1: Habilitar Verificación en 2 Pasos

1. Ve a: https://myaccount.google.com/security
2. Busca "Verificación en 2 pasos"
3. Actívala si no lo está

### Paso 2: Crear Contraseña de Aplicación

1. En la misma página de seguridad
2. Busca "Contraseñas de aplicaciones"
3. Selecciona:
   - Aplicación: Correo
   - Dispositivo: Otro (escribe "Tablón Trabajos")
4. Copia la contraseña generada (16 caracteres)

### Paso 3: Configurar en config.php

Edita el archivo `config.php` y modifica estas líneas:

```php
// Configuración de email (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@gmail.com');          // ← Tu email de Gmail
define('SMTP_PASS', 'abcd efgh ijkl mnop');         // ← La contraseña de 16 caracteres
define('SMTP_FROM', 'tu_email@gmail.com');          // ← Tu email de Gmail
define('SMTP_FROM_NAME', 'Tablón de Trabajos');

// Activar envío de emails
define('ENABLE_EMAIL_NOTIFICATIONS', true);         // ← Cambiar a true
```

## Probar el Sistema

1. Regístrate con tu email real
2. Publica un trabajo
3. Espera que un admin lo apruebe
4. Deberías recibir un email de notificación

## Otros Proveedores de Email

### Para Outlook/Hotmail:
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
```

### Para Yahoo:
```php
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
```

### Para Servidor SMTP Propio:
```php
define('SMTP_HOST', 'mail.tudominio.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@tudominio.com');
define('SMTP_PASS', 'tu_password');
```

## Desactivar Emails Temporalmente

Si no quieres configurar emails ahora, simplemente deja:

```php
define('ENABLE_EMAIL_NOTIFICATIONS', false);
```

El sistema funcionará perfectamente, solo sin emails. Las notificaciones seguirán apareciendo en la aplicación.

## Solución de Problemas

### Error: "Could not authenticate"
- Verifica que la contraseña de aplicación sea correcta
- Asegúrate de haber activado la verificación en 2 pasos

### Error: "Could not connect to SMTP host"
- Verifica tu conexión a internet
- Intenta cambiar el puerto a 465 y usar SSL:
  ```php
  define('SMTP_PORT', 465);
  // En notificaciones.php cambiar:
  $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
  ```

### Emails no llegan
- Revisa la carpeta de SPAM
- Espera unos minutos (puede haber retraso)
- Verifica que el email destinatario sea correcto

### Error: "Class PHPMailer not found"
- Verifica que los archivos estén en la carpeta `phpmailer/`
- Revisa que los nombres sean exactos (con mayúsculas)
- Si usaste Composer, verifica que exista `vendor/autoload.php`

## Verificar Instalación

Crea un archivo `test_email.php` en la carpeta del proyecto:

```php
<?php
require_once 'config.php';
require_once 'notificaciones.php';

$resultado = enviarEmail(
    'tu_email@gmail.com',
    'Prueba de Email',
    '<h1>¡Funciona!</h1><p>El sistema de emails está configurado correctamente.</p>'
);

if ($resultado) {
    echo "✅ Email enviado correctamente. Revisa tu bandeja de entrada.";
} else {
    echo "❌ Error al enviar email. Revisa la configuración.";
}
?>
```

Accede a: `http://localhost/AplicacionesWeb/U3/U3Actividad7/test_email.php`

## Archivos que Usan Email

- `notificaciones.php` - Función `enviarEmail()` y todas las notificaciones
- `config.php` - Configuración SMTP

## Nota Importante

**El sistema funciona completamente sin emails activados.** Los emails son un EXTRA opcional (+3 puntos). Todas las notificaciones aparecen en la aplicación independientemente de si los emails están activados o no.
