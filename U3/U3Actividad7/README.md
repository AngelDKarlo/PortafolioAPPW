# Tablón de Trabajos

Sistema completo de gestión de trabajos con notificaciones y sistema de postulaciones.

## Características

✅ **Sistema de Autenticación**
- Login y registro de usuarios
- Roles: Usuario normal y Administrador
- Sesiones seguras con PHP

✅ **Publicación de Trabajos**
- Los usuarios pueden publicar ofertas de trabajo
- Los trabajos quedan pendientes de aprobación
- Formulario completo con título, descripción, ubicación, salario y tipo

✅ **Panel de Administración**
- Los administradores revisan y aprueban/rechazan trabajos
- Estadísticas del sistema
- Vista de todos los trabajos pendientes

✅ **Tablón de Trabajos**
- Muestra solo trabajos aprobados
- Filtros por tipo de trabajo
- Búsqueda por título, descripción o ubicación
- Diseño responsivo con cards

✅ **Sistema de Postulaciones**
- Los usuarios pueden postularse a trabajos
- Mensaje personalizado para el empleador
- No se puede postular al mismo trabajo dos veces
- Vista de todas las postulaciones del usuario

✅ **Gestión de Candidatos**
- Los publicadores ven candidatos en "Mis Trabajos"
- Pueden aceptar o rechazar postulaciones
- Vista detallada de cada candidato con su mensaje

✅ **Sistema de Notificaciones**
- Notificaciones en la base de datos
- Notificaciones en tiempo real en la navbar
- Centro de notificaciones con historial
- Marcar como leídas (individual o todas)
- Tipos de notificaciones:
  - Nueva postulación (para publicador)
  - Trabajo aprobado/rechazado (para quien publicó)
  - Postulación aceptada/rechazada (para candidato)

✅ **Notificaciones por Email (EXTRA +3 puntos)**
- Integración con PHPMailer
- Envío automático de emails para todas las notificaciones
- Configuración flexible (se puede activar/desactivar)

## Instalación

### 1. Configurar la Base de Datos

```bash
# Importar el archivo database.sql en phpMyAdmin o desde la línea de comandos:
mysql -u root -p < database.sql
```

El script SQL crea:
- Base de datos `tablon_trabajos`
- Tablas: usuarios, trabajos, postulaciones, notificaciones
- Usuario administrador por defecto
- Usuarios de prueba

### 2. Configurar la Conexión

Editar `config.php` y ajustar las credenciales de la base de datos:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tablon_trabajos');
```

### 3. Usuarios de Prueba

**Administrador:**
- Email: admin@tablon.com
- Password: admin123

**Usuarios normales:**
- Email: juan@example.com / Password: 123456
- Email: maria@example.com / Password: 123456
- Email: carlos@example.com / Password: 123456

## Configuración de Email (EXTRA - Opcional)

Para habilitar el envío de notificaciones por correo electrónico:

### Opción 1: Instalación Manual de PHPMailer

1. Descargar PHPMailer desde: https://github.com/PHPMailer/PHPMailer

2. Crear carpeta `phpmailer` en el directorio del proyecto

3. Copiar los siguientes archivos a la carpeta `phpmailer/`:
   - PHPMailer.php
   - SMTP.php
   - Exception.php

### Opción 2: Instalación con Composer (Recomendado)

```bash
cd /opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7
composer require phpmailer/phpmailer
```

Si usas Composer, modifica `notificaciones.php` línea 17-19:

```php
// Cambiar:
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';
require_once 'phpmailer/Exception.php';

// Por:
require_once 'vendor/autoload.php';
```

### Configurar Credenciales de Email

Editar `config.php` y configurar:

```php
// Para Gmail, necesitas una "Contraseña de aplicación"
// Instrucciones: https://support.google.com/accounts/answer/185833

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@gmail.com');
define('SMTP_PASS', 'tu_password_app'); // Contraseña de aplicación
define('SMTP_FROM', 'tu_email@gmail.com');
define('SMTP_FROM_NAME', 'Tablón de Trabajos');

// Activar envío de emails
define('ENABLE_EMAIL_NOTIFICATIONS', true);
```

### Obtener Contraseña de Aplicación de Gmail

1. Ir a https://myaccount.google.com/security
2. Activar "Verificación en 2 pasos"
3. Buscar "Contraseñas de aplicaciones"
4. Generar una contraseña para "Correo"
5. Usar esa contraseña en `SMTP_PASS`

## Estructura del Proyecto

```
U3Actividad7/
├── config.php                  # Configuración general y BD
├── database.sql               # Script SQL para crear BD
├── login.php                  # Login y registro
├── index.php                  # Tablón de trabajos (página principal)
├── publicar_trabajo.php       # Formulario para publicar trabajos
├── ver_trabajo.php            # Detalle de trabajo y postulación
├── mis_trabajos.php           # Gestión de trabajos propios y candidatos
├── mis_postulaciones.php      # Ver postulaciones realizadas
├── ver_notificaciones.php     # Centro de notificaciones
├── admin.php                  # Panel de administración
├── notificaciones.php         # Funciones de notificaciones y email
├── postulacion_card.php       # Componente reutilizable
├── logout.php                 # Cerrar sesión
└── README.md                  # Este archivo
```

## Funcionalidades Principales

### Para Usuarios Normales:
1. Publicar trabajos (pendientes de aprobación)
2. Ver tablón de trabajos aprobados
3. Postularse a trabajos
4. Ver sus postulaciones y estado
5. Gestionar candidatos en sus trabajos
6. Recibir notificaciones

### Para Administradores:
- Todo lo anterior más:
- Revisar trabajos pendientes
- Aprobar o rechazar trabajos
- Ver estadísticas del sistema

## Características Técnicas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL con PDO
- **Seguridad**: 
  - Contraseñas hasheadas con password_hash()
  - Consultas preparadas (prevención SQL Injection)
  - Validación de sesiones
  - Control de acceso por roles
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Diseño**: Responsive, gradientes modernos
- **Email**: PHPMailer con SMTP

## Flujo de Trabajo

1. **Usuario publica trabajo** → Estado: Pendiente
2. **Admin revisa** → Aprueba/Rechaza → Notificación al publicador
3. **Trabajo aprobado** → Visible en tablón
4. **Usuario se postula** → Notificación al publicador
5. **Publicador revisa candidatos** → Acepta/Rechaza
6. **Candidato recibe notificación** → Aceptado/Rechazado

## Notificaciones Implementadas

| Evento | Destinatario | Tipo |
|--------|--------------|------|
| Nueva postulación | Publicador del trabajo | nueva_postulacion |
| Trabajo aprobado | Quien publicó | trabajo_aprobado |
| Trabajo rechazado | Quien publicó | trabajo_rechazado |
| Postulación aceptada | Candidato | postulacion_aceptada |
| Postulación rechazada | Candidato | postulacion_rechazada |

Todas las notificaciones se guardan en BD y opcionalmente se envían por email.

## Puntos Extras

✅ **Sistema de notificaciones por email (+3 puntos)**
- PHPMailer integrado
- Emails HTML formateados
- Configuración flexible
- Manejo de errores

## URLs del Sistema

- **Login**: http://localhost/AplicacionesWeb/U3/U3Actividad7/login.php
- **Inicio**: http://localhost/AplicacionesWeb/U3/U3Actividad7/index.php
- **Admin**: http://localhost/AplicacionesWeb/U3/U3Actividad7/admin.php

## Capturas Recomendadas para Documentación

1. Pantalla de login/registro
2. Tablón de trabajos con filtros
3. Formulario de publicación
4. Panel de administración
5. Vista de candidatos
6. Centro de notificaciones
7. Ejemplo de email recibido

## Notas

- El sistema usa sesiones PHP para autenticación
- Las contraseñas se guardan hasheadas
- El contador de notificaciones es en tiempo real
- Los trabajos rechazados no se muestran en el tablón
- No se puede postular al mismo trabajo dos veces
- El publicador no puede postularse a su propio trabajo

## Autor

Creado para la Actividad 7 - Unidad 3
Aplicaciones Web
