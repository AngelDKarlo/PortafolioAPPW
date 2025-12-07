# 📚 Índice Completo del Sistema

## 📁 Archivos del Proyecto (20 archivos)

### 📄 Archivos PHP Principales (14 archivos)

| Archivo | Descripción | Acceso |
|---------|-------------|--------|
| `config.php` | Configuración BD y funciones globales | Backend |
| `login.php` | Login y registro de usuarios | Público |
| `index.php` | Tablón principal de trabajos | Usuario |
| `publicar_trabajo.php` | Formulario publicar ofertas | Usuario |
| `ver_trabajo.php` | Detalle de trabajo + postulación | Usuario |
| `mis_trabajos.php` | Gestionar trabajos propios | Usuario |
| `mis_postulaciones.php` | Ver postulaciones realizadas | Usuario |
| `ver_notificaciones.php` | Centro de notificaciones | Usuario |
| `admin.php` | Panel de administración | Admin |
| `notificaciones.php` | Sistema notificaciones y email | Backend |
| `postulacion_card.php` | Componente reutilizable | Backend |
| `logout.php` | Cerrar sesión | Usuario |
| `test.php` | Verificador del sistema | Público |

### 📝 Archivos de Documentación (4 archivos)

| Archivo | Contenido |
|---------|-----------|
| `README.md` | Documentación general completa |
| `INSTALACION.md` | Guía paso a paso de instalación |
| `INSTALACION_EMAIL.md` | Configuración de emails (extra) |
| `ARQUITECTURA.md` | Diagramas y flujos del sistema |

### 🗄️ Base de Datos (1 archivo)

| Archivo | Descripción |
|---------|-------------|
| `database.sql` | Script completo de BD con datos de prueba |

### ⚙️ Configuración (2 archivos)

| Archivo | Propósito |
|---------|-----------|
| `.htaccess` | Seguridad y configuración Apache |
| `.gitignore` | Archivos a ignorar en Git |

## 🎯 Funcionalidades Implementadas

### ✅ Requerimientos Obligatorios

- [x] **Registro de trabajos con descripción**
  - Formulario completo en `publicar_trabajo.php`
  - Campos: título, descripción, ubicación, salario, tipo
  - Validación de datos

- [x] **Mostrar trabajos**
  - Tablón principal en `index.php`
  - Solo muestra trabajos aprobados
  - Filtros por tipo de trabajo
  - Búsqueda por palabras clave

- [x] **Revisión y aceptación por administradores**
  - Panel en `admin.php`
  - Aprobar/rechazar trabajos
  - Estadísticas del sistema
  - Solo accesible por admins

- [x] **Postulación con notificación al publicador**
  - Sistema en `ver_trabajo.php`
  - Mensaje personalizado
  - Notificación automática al publicador
  - No permite duplicados

- [x] **Notificación a candidatos (aceptados/rechazados)**
  - Gestión en `mis_trabajos.php`
  - Aceptar/rechazar candidatos
  - Notificación automática al candidato
  - Email opcional

### ⭐ Extra (+3 puntos)

- [x] **Notificaciones por correo electrónico**
  - Sistema completo con PHPMailer
  - 5 tipos de notificaciones por email
  - Configuración flexible (activar/desactivar)
  - Templates HTML formateados
  - Documentación completa

## 🗂️ Estructura de la Base de Datos

### Tabla: `usuarios`
- Almacena usuarios y administradores
- Contraseñas hasheadas con bcrypt
- Campo `rol` para diferenciación
- 4 usuarios de prueba incluidos

### Tabla: `trabajos`
- Ofertas de trabajo publicadas
- Estados: pendiente, aprobado, rechazado
- Relación con usuario publicador
- Campos completos para descripción

### Tabla: `postulaciones`
- Candidaturas a trabajos
- Estados: pendiente, aceptado, rechazado
- Relación trabajo-candidato
- Mensaje personalizado

### Tabla: `notificaciones`
- Sistema de notificaciones interno
- 5 tipos diferentes
- Estado leída/no leída
- Fecha y referencia

## 🔐 Usuarios de Prueba

### Administrador
```
Email:    admin@tablon.com
Password: admin123
Rol:      admin
```

### Usuarios Normales
```
Email:    juan@example.com
Password: 123456
Rol:      usuario

Email:    maria@example.com
Password: 123456
Rol:      usuario

Email:    carlos@example.com
Password: 123456
Rol:      usuario
```

## 📊 Tipos de Trabajo Soportados

1. **Tiempo Completo** - Jornada completa de 40+ horas
2. **Medio Tiempo** - Jornada parcial
3. **Freelance** - Trabajo por proyecto
4. **Prácticas** - Prácticas profesionales

## 🔔 Tipos de Notificaciones

| Tipo | Evento | Destinatario | Canal |
|------|--------|--------------|-------|
| `nueva_postulacion` | Alguien se postula | Publicador | App + Email |
| `trabajo_aprobado` | Admin aprueba trabajo | Publicador | App + Email |
| `trabajo_rechazado` | Admin rechaza trabajo | Publicador | App + Email |
| `postulacion_aceptada` | Publicador acepta | Candidato | App + Email |
| `postulacion_rechazada` | Publicador rechaza | Candidato | App + Email |

## 🎨 Páginas y URLs

### Páginas Públicas
- `/login.php` - Login y registro
- `/test.php` - Verificador del sistema

### Páginas de Usuario
- `/index.php` - Tablón de trabajos
- `/ver_trabajo.php?id=X` - Detalle de trabajo
- `/publicar_trabajo.php` - Publicar oferta
- `/mis_trabajos.php` - Gestionar mis trabajos
- `/mis_postulaciones.php` - Ver mis postulaciones
- `/ver_notificaciones.php` - Centro de notificaciones
- `/logout.php` - Cerrar sesión

### Páginas de Administrador
- `/admin.php` - Panel de administración

## 🛠️ Tecnologías Usadas

### Backend
- PHP 7.4+
- MySQL 5.7+ con PDO
- PHPMailer 6.x (opcional)

### Frontend
- HTML5 semántico
- CSS3 con Flexbox y Grid
- JavaScript Vanilla
- Diseño responsive

### Seguridad
- Password hashing (bcrypt)
- Prepared statements (SQL injection)
- Session management
- CSRF protection
- Input sanitization
- Role-based access control

## 📈 Estadísticas del Proyecto

- **Total archivos**: 20
- **Archivos PHP**: 14
- **Documentación**: 4 archivos markdown
- **Tablas BD**: 4
- **Líneas de código**: ~2,500+
- **Páginas web**: 11
- **Roles**: 2
- **Tipos notificaciones**: 5
- **Estados trabajo**: 3
- **Estados postulación**: 3

## 🚀 Flujos Principales

### 1. Flujo Completo de Publicación
```
Usuario → Publica → Admin Revisa → Aprueba → 
Visible en Tablón → Otro usuario ve → Se postula → 
Publicador revisa → Acepta/Rechaza → Candidato notificado
```

### 2. Flujo de Notificaciones
```
Evento → Guarda en BD → Muestra en app → 
Contador actualiza → Si emails activos → Envía email
```

### 3. Flujo de Autenticación
```
Login → Valida credenciales → Crea sesión → 
Verifica rol → Redirige según permisos
```

## 🎯 Casos de Uso Implementados

### Usuario Normal
1. Registrarse en el sistema
2. Iniciar sesión
3. Publicar un trabajo (queda pendiente)
4. Ver tablón de trabajos aprobados
5. Buscar y filtrar trabajos
6. Ver detalle de un trabajo
7. Postularse a un trabajo
8. Ver mis postulaciones y su estado
9. Ver mis trabajos publicados
10. Ver candidatos de mis trabajos
11. Aceptar/rechazar candidatos
12. Ver notificaciones
13. Marcar notificaciones como leídas
14. Cerrar sesión

### Administrador
1. Todo lo del usuario normal
2. Acceder al panel de administración
3. Ver trabajos pendientes de aprobación
4. Aprobar trabajos
5. Rechazar trabajos
6. Ver estadísticas del sistema

## 📝 Validaciones Implementadas

- ✅ No se puede publicar trabajo sin título ni descripción
- ✅ No se puede registrar con email duplicado
- ✅ Contraseña mínimo 6 caracteres
- ✅ No se puede postular al mismo trabajo dos veces
- ✅ No se puede postular a tu propio trabajo
- ✅ Solo admin puede aprobar/rechazar trabajos
- ✅ Solo publicador puede gestionar candidatos de su trabajo
- ✅ Las contraseñas no coinciden → error
- ✅ Solo trabajos aprobados son visibles

## 🔒 Seguridad Adicional

- Headers de seguridad en `.htaccess`
- Protección de archivos sensibles
- Prevención de directory listing
- XSS protection
- Clickjacking protection
- Content type sniffing prevention

## 📦 Instalación Rápida

```bash
# 1. Clonar/copiar archivos
cd /opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7

# 2. Importar base de datos
mysql -u root -p < database.sql

# 3. Verificar instalación
# Abrir: http://localhost/.../test.php

# 4. Acceder al sistema
# Abrir: http://localhost/.../login.php
```

## 📞 Soporte y Documentación

- Ver `README.md` para documentación general
- Ver `INSTALACION.md` para guía paso a paso
- Ver `INSTALACION_EMAIL.md` para configurar emails
- Ver `ARQUITECTURA.md` para diagramas del sistema
- Ejecutar `test.php` para verificar instalación

## ✨ Características Destacadas

1. ✅ **Sistema completo** - Desde publicación hasta contratación
2. ✅ **Notificaciones duales** - App + Email opcional
3. ✅ **Panel admin** - Moderación de contenido
4. ✅ **Responsive** - Funciona en móviles
5. ✅ **Seguro** - Múltiples capas de protección
6. ✅ **Moderno** - Diseño atractivo con gradientes
7. ✅ **Completo** - CRUD para todos los recursos
8. ✅ **Documentado** - 4 archivos de documentación

## 🎓 Cumplimiento de Requisitos

| Requisito | Estado | Implementación |
|-----------|--------|----------------|
| Registrar trabajos | ✅ | `publicar_trabajo.php` |
| Mostrar trabajos | ✅ | `index.php` |
| Admins revisan | ✅ | `admin.php` |
| Postulación | ✅ | `ver_trabajo.php` |
| Notif publicador | ✅ | Sistema completo |
| Notif candidatos | ✅ | Sistema completo |
| Email notif (Extra) | ✅ | PHPMailer integrado |

## 🏆 Puntos Extras

**Sistema de Email**: +3 puntos
- PHPMailer correctamente integrado
- 5 tipos de emails implementados
- Configuración documentada
- Activación/desactivación flexible
- Templates HTML profesionales

---

**Total archivos creados**: 20
**Estado**: ✅ COMPLETO
**Puntos extra**: +3 (Email)
**Fecha**: Diciembre 2025
