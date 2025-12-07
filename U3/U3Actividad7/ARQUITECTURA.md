# Arquitectura y Flujo del Sistema

## 🏗️ Arquitectura del Sistema

```
┌─────────────────────────────────────────────────────────────┐
│                     TABLÓN DE TRABAJOS                       │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌──────────────┐     ┌──────────────┐     ┌─────────────┐ │
│  │   USUARIOS   │────▶│  TRABAJOS    │────▶│ ADMIN PANEL │ │
│  │  (Login/Reg) │     │ (Publicación)│     │ (Aprobación)│ │
│  └──────────────┘     └──────────────┘     └─────────────┘ │
│         │                     │                     │        │
│         ▼                     ▼                     ▼        │
│  ┌──────────────┐     ┌──────────────┐     ┌─────────────┐ │
│  │POSTULACIONES │────▶│ NOTIFICACION │────▶│   EMAILS    │ │
│  │ (Candidatos) │     │   (Sistema)  │     │ (PHPMailer) │ │
│  └──────────────┘     └──────────────┘     └─────────────┘ │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

## 📊 Base de Datos

```
┌────────────────┐         ┌────────────────┐
│   USUARIOS     │         │    TRABAJOS    │
├────────────────┤         ├────────────────┤
│ • id           │◀───┐    │ • id           │
│ • nombre       │    │    │ • titulo       │
│ • email        │    │    │ • descripcion  │
│ • password     │    │    │ • ubicacion    │
│ • rol          │    │    │ • salario      │
│ • fecha_reg    │    │    │ • tipo         │
└────────────────┘    │    │ • estado       │
                      │    │ • id_usuario   │───┘
                      │    │ • fecha_pub    │
                      │    └────────────────┘
                      │            │
                      │            │
┌────────────────┐    │    ┌───────▼────────┐
│ NOTIFICACIONES │    │    │ POSTULACIONES  │
├────────────────┤    │    ├────────────────┤
│ • id           │    │    │ • id           │
│ • id_usuario   │────┘    │ • id_trabajo   │───┐
│ • tipo         │         │ • id_candidato │───┤
│ • mensaje      │         │ • mensaje      │   │
│ • leida        │         │ • estado       │   │
│ • fecha        │         │ • fecha_post   │   │
└────────────────┘         └────────────────┘   │
                                   │             │
                                   └─────────────┘
```

## 🔄 Flujo de Trabajo

### 1️⃣ Publicación de Trabajo

```
Usuario Normal
    │
    ├─▶ Llena formulario (publicar_trabajo.php)
    │       │
    │       ├─▶ Título
    │       ├─▶ Descripción
    │       ├─▶ Ubicación
    │       ├─▶ Salario
    │       └─▶ Tipo
    │
    └─▶ Trabajo creado con estado: PENDIENTE
            │
            └─▶ Espera aprobación del admin
```

### 2️⃣ Aprobación por Administrador

```
Administrador
    │
    ├─▶ Accede a admin.php
    │
    ├─▶ Ve lista de trabajos PENDIENTES
    │
    └─▶ Decide:
        │
        ├─▶ APROBAR
        │   │
        │   ├─▶ Estado cambia a: APROBADO
        │   ├─▶ Trabajo visible en tablón
        │   ├─▶ Notificación al publicador ✉️
        │   └─▶ Email al publicador (opcional) 📧
        │
        └─▶ RECHAZAR
            │
            ├─▶ Estado cambia a: RECHAZADO
            ├─▶ Trabajo NO visible
            ├─▶ Notificación al publicador ✉️
            └─▶ Email al publicador (opcional) 📧
```

### 3️⃣ Postulación a Trabajo

```
Usuario
    │
    ├─▶ Ve tablón (index.php)
    │
    ├─▶ Filtra/Busca trabajos
    │
    ├─▶ Selecciona trabajo (ver_trabajo.php)
    │
    ├─▶ Escribe mensaje de postulación
    │
    └─▶ Envía postulación
        │
        ├─▶ Postulación guardada con estado: PENDIENTE
        ├─▶ Notificación al PUBLICADOR ✉️
        ├─▶ Email al PUBLICADOR (opcional) 📧
        └─▶ Ya no puede volver a postularse
```

### 4️⃣ Gestión de Candidatos

```
Publicador del Trabajo
    │
    ├─▶ Accede a "Mis Trabajos" (mis_trabajos.php)
    │
    ├─▶ Ve lista de postulaciones
    │
    ├─▶ Lee mensaje del candidato
    │
    └─▶ Decide:
        │
        ├─▶ ACEPTAR
        │   │
        │   ├─▶ Estado cambia a: ACEPTADO
        │   ├─▶ Notificación al CANDIDATO ✉️
        │   └─▶ Email al CANDIDATO (opcional) 📧
        │
        └─▶ RECHAZAR
            │
            ├─▶ Estado cambia a: RECHAZADO
            ├─▶ Notificación al CANDIDATO ✉️
            └─▶ Email al CANDIDATO (opcional) 📧
```

## 🔔 Sistema de Notificaciones

### Tipos de Notificaciones

| Tipo | Evento | Destinatario | Icono |
|------|--------|--------------|-------|
| `nueva_postulacion` | Alguien se postula | Publicador | 👤 |
| `trabajo_aprobado` | Admin aprueba | Publicador | ✅ |
| `trabajo_rechazado` | Admin rechaza | Publicador | ❌ |
| `postulacion_aceptada` | Publicador acepta | Candidato | 🎉 |
| `postulacion_rechazada` | Publicador rechaza | Candidato | 📋 |

### Flujo de Notificación

```
Evento Ocurre
    │
    ├─▶ Se guarda en tabla NOTIFICACIONES
    │   │
    │   └─▶ Visible en ver_notificaciones.php
    │       Contador en navbar
    │
    └─▶ Si ENABLE_EMAIL_NOTIFICATIONS = true
        │
        └─▶ Se envía email vía PHPMailer
            │
            ├─▶ SMTP (Gmail, Outlook, etc.)
            └─▶ Email HTML formateado
```

## 🔐 Sistema de Roles

### Usuario Normal
- ✅ Publicar trabajos
- ✅ Ver tablón de trabajos
- ✅ Postularse a trabajos
- ✅ Ver sus postulaciones
- ✅ Gestionar candidatos de sus trabajos
- ✅ Recibir notificaciones
- ❌ Aprobar/rechazar trabajos de otros

### Administrador
- ✅ Todo lo del usuario normal
- ✅ Ver panel de administración
- ✅ Aprobar/rechazar trabajos pendientes
- ✅ Ver estadísticas del sistema

## 🛡️ Seguridad Implementada

```
┌─────────────────────────────────────┐
│      MEDIDAS DE SEGURIDAD           │
├─────────────────────────────────────┤
│                                      │
│ ✓ Contraseñas hasheadas             │
│   (password_hash + bcrypt)           │
│                                      │
│ ✓ Consultas preparadas               │
│   (PDO prepared statements)          │
│                                      │
│ ✓ Validación de sesiones             │
│   (isLoggedIn, isAdmin)              │
│                                      │
│ ✓ Control de acceso por roles        │
│   (requireLogin, requireAdmin)       │
│                                      │
│ ✓ Sanitización de entradas           │
│   (htmlspecialchars, trim)           │
│                                      │
│ ✓ CSRF Protection                    │
│   (Validación de origen)             │
│                                      │
│ ✓ Restricción de duplicados          │
│   (UNIQUE en postulaciones)          │
│                                      │
└─────────────────────────────────────┘
```

## 📱 Páginas del Sistema

```
┌─────────────────────────────────────────────┐
│              ESTRUCTURA WEB                  │
├─────────────────────────────────────────────┤
│                                              │
│  PUBLIC (Sin login)                          │
│  └─▶ login.php         Login y registro     │
│                                              │
│  USUARIOS (Con login)                        │
│  ├─▶ index.php         Tablón principal     │
│  ├─▶ ver_trabajo.php   Detalle + postular   │
│  ├─▶ publicar_trabajo.php  Publicar         │
│  ├─▶ mis_trabajos.php      Gestión propia   │
│  ├─▶ mis_postulaciones.php Ver postulaciones│
│  ├─▶ ver_notificaciones.php Centro notif.   │
│  └─▶ logout.php        Cerrar sesión        │
│                                              │
│  ADMIN (Solo admin)                          │
│  └─▶ admin.php         Panel administración │
│                                              │
│  BACKEND                                     │
│  ├─▶ config.php        Configuración DB     │
│  ├─▶ notificaciones.php Funciones notif.    │
│  └─▶ postulacion_card.php Componente        │
│                                              │
└─────────────────────────────────────────────┘
```

## 📧 Sistema de Email (Opcional +3 puntos)

```
┌──────────────────────────────────────────┐
│          PHPMAILER INTEGRATION           │
├──────────────────────────────────────────┤
│                                           │
│  Configuración en config.php:             │
│  • SMTP_HOST (smtp.gmail.com)            │
│  • SMTP_PORT (587)                       │
│  • SMTP_USER (email)                     │
│  • SMTP_PASS (password app)              │
│  • ENABLE_EMAIL_NOTIFICATIONS            │
│                                           │
│  Función: enviarEmail()                   │
│  • HTML formateado                        │
│  • Destinatario dinámico                  │
│  • Asunto personalizado                   │
│  • Manejo de errores                      │
│                                           │
│  Activado en:                             │
│  • notificarNuevaPostulacion()           │
│  • notificarTrabajoAprobado()            │
│  • notificarTrabajoRechazado()           │
│  • notificarPostulacionAceptada()        │
│  • notificarPostulacionRechazada()       │
│                                           │
└──────────────────────────────────────────┘
```

## 🎨 Tecnologías Utilizadas

- **Backend**: PHP 7.4+ con PDO
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Email**: PHPMailer 6.x (opcional)
- **Servidor**: Apache con mod_rewrite
- **Seguridad**: Bcrypt, Prepared Statements, Session Management

## 📈 Estadísticas del Proyecto

- **Archivos PHP**: 14
- **Tablas BD**: 4
- **Roles**: 2 (Usuario, Admin)
- **Tipos de Notificaciones**: 5
- **Estados de Trabajo**: 3 (Pendiente, Aprobado, Rechazado)
- **Estados de Postulación**: 3 (Pendiente, Aceptado, Rechazado)
- **Líneas de Código**: ~2500+

## 🚀 Características Destacadas

✨ **Sistema Completo**: Desde publicación hasta contratación
✨ **Notificaciones Duales**: En app + email opcional
✨ **Panel Admin**: Moderación de contenido
✨ **Responsive Design**: Funciona en móviles
✨ **Seguridad Robusta**: Múltiples capas de protección
✨ **UX Optimizada**: Diseño intuitivo y moderno
✨ **Filtros Avanzados**: Búsqueda y filtrado de trabajos
✨ **Gestión Completa**: CRUD completo para todos los recursos
