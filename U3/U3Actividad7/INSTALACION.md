# 🚀 Guía de Instalación Paso a Paso

## Requisitos Previos

- ✅ XAMPP/LAMPP instalado y funcionando
- ✅ PHP 7.4 o superior
- ✅ MySQL 5.7 o superior
- ✅ Navegador web moderno

## Paso 1: Preparar el Entorno

### 1.1 Iniciar Servicios

```bash
# En Linux (LAMPP)
sudo /opt/lampp/lampp start

# En Windows (XAMPP)
# Abrir el Panel de Control de XAMPP
# Iniciar Apache y MySQL
```

### 1.2 Verificar que los servicios están corriendo

- Apache: http://localhost
- phpMyAdmin: http://localhost/phpmyadmin

## Paso 2: Crear la Base de Datos

### Opción A: Desde phpMyAdmin (Recomendado)

1. Abre tu navegador y ve a: http://localhost/phpmyadmin
2. Haz clic en "Nuevo" en el panel izquierdo
3. Haz clic en la pestaña "Importar"
4. Selecciona el archivo `database.sql`
5. Haz clic en "Continuar"

### Opción B: Desde la Línea de Comandos

```bash
cd /opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7

# Importar la base de datos
mysql -u root -p < database.sql

# Cuando te pida la contraseña, presiona Enter (si no tiene contraseña)
# o ingresa la contraseña de root de MySQL
```

### Opción C: Copiar y pegar manualmente

1. Abre el archivo `database.sql`
2. Copia todo el contenido
3. Ve a phpMyAdmin → SQL
4. Pega el contenido
5. Haz clic en "Continuar"

## Paso 3: Verificar la Instalación

### 3.1 Verificar Base de Datos

En phpMyAdmin, deberías ver:
- Base de datos: `tablon_trabajos`
- Tablas: `usuarios`, `trabajos`, `postulaciones`, `notificaciones`
- Registros: 4 usuarios de prueba

### 3.2 Ejecutar Test del Sistema

Abre en tu navegador:
```
http://localhost/AplicacionesWeb/U3/U3Actividad7/test.php
```

Deberías ver:
- ✓ Todas las verificaciones en verde
- ⚠ PHPMailer en amarillo es normal (opcional)

## Paso 4: Configurar Conexión (Si es necesario)

Si tu configuración de MySQL es diferente, edita `config.php`:

```php
define('DB_HOST', 'localhost');      // Cambiar si es necesario
define('DB_USER', 'root');           // Tu usuario MySQL
define('DB_PASS', '');               // Tu contraseña MySQL
define('DB_NAME', 'tablon_trabajos');
```

## Paso 5: Probar el Sistema

### 5.1 Acceder al Login

```
http://localhost/AplicacionesWeb/U3/U3Actividad7/login.php
```

### 5.2 Iniciar Sesión como Administrador

```
Email: admin@tablon.com
Password: admin123
```

### 5.3 Iniciar Sesión como Usuario Normal

```
Email: juan@example.com
Password: 123456
```

## Paso 6: Probar Funcionalidades

### Como Usuario Normal:

1. **Publicar un Trabajo**
   - Ir a "Publicar"
   - Llenar el formulario
   - Enviar
   - Estado: PENDIENTE (esperando aprobación)

2. **Ver Trabajos**
   - Ir a "Inicio"
   - Ver trabajos aprobados
   - Usar filtros y búsqueda

3. **Postularse a un Trabajo**
   - Click en un trabajo
   - Escribir mensaje
   - Enviar postulación
   - Ver en "Mis Postulaciones"

### Como Administrador:

1. **Aprobar/Rechazar Trabajos**
   - Ir a "Admin"
   - Ver trabajos pendientes
   - Aprobar o rechazar
   - El publicador recibe notificación

2. **Ver Estadísticas**
   - Dashboard con números
   - Trabajos pendientes
   - Total usuarios
   - Total postulaciones

### Probar Notificaciones:

1. **Ver Notificaciones**
   - Click en "🔔 Notificaciones" en la navbar
   - Ver contador de no leídas
   - Marcar como leídas

2. **Tipos de Notificaciones a Probar**
   - Publicar trabajo → Admin lo aprueba → Recibes notificación
   - Postularse a trabajo → Publicador recibe notificación
   - Aceptar/rechazar candidato → Candidato recibe notificación

## Paso 7: Configurar Emails (OPCIONAL +3 puntos)

Si quieres activar las notificaciones por email, sigue estas instrucciones:

### 7.1 Instalar PHPMailer

**Opción A: Descarga Manual**
```bash
# Descargar desde: https://github.com/PHPMailer/PHPMailer/releases
# Extraer y copiar src/ a phpmailer/
```

**Opción B: Con Composer**
```bash
cd /opt/lampp/htdocs/AplicacionesWeb/U3/U3Actividad7
composer require phpmailer/phpmailer
```

### 7.2 Configurar Gmail

1. **Habilitar verificación en 2 pasos**
   - https://myaccount.google.com/security
   - Activar "Verificación en 2 pasos"

2. **Crear contraseña de aplicación**
   - En la misma página → "Contraseñas de aplicaciones"
   - Seleccionar "Correo" y "Otro"
   - Copiar la contraseña generada (16 caracteres)

3. **Configurar en config.php**
   ```php
   define('SMTP_USER', 'tu_email@gmail.com');
   define('SMTP_PASS', 'abcd efgh ijkl mnop'); // Contraseña de app
   define('ENABLE_EMAIL_NOTIFICATIONS', true); // Cambiar a true
   ```

### 7.3 Probar Emails

1. Crear un archivo `test_email.php`:
   ```php
   <?php
   require_once 'config.php';
   require_once 'notificaciones.php';
   
   $resultado = enviarEmail(
       'tu_email@gmail.com',
       'Test',
       '<h1>Funciona!</h1>'
   );
   
   echo $resultado ? "✅ OK" : "❌ Error";
   ?>
   ```

2. Abrir: `http://localhost/.../test_email.php`
3. Verificar tu bandeja de entrada

Ver instrucciones completas en: `INSTALACION_EMAIL.md`

## Solución de Problemas Comunes

### Error: "Access denied for user 'root'@'localhost'"

**Solución**: Edita `config.php` con tus credenciales correctas de MySQL

### Error: "Base de datos no encontrada"

**Solución**: Importa el archivo `database.sql` en phpMyAdmin

### Error: "Cannot modify header information"

**Solución**: Asegúrate de que no haya espacios o saltos de línea antes de `<?php` en los archivos

### Página en blanco

**Solución**: Activa la visualización de errores en `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Los estilos no se ven bien

**Solución**: Verifica que la ruta en la URL sea correcta

### Notificaciones no aparecen

**Solución**: 
1. Verifica que la tabla `notificaciones` exista
2. Revisa `notificaciones.php` que las funciones se llamen correctamente

## Estructura de URLs

Una vez instalado, las URLs serán:

```
Login:          http://localhost/AplicacionesWeb/U3/U3Actividad7/login.php
Inicio:         http://localhost/AplicacionesWeb/U3/U3Actividad7/index.php
Admin:          http://localhost/AplicacionesWeb/U3/U3Actividad7/admin.php
Publicar:       http://localhost/AplicacionesWeb/U3/U3Actividad7/publicar_trabajo.php
Mis Trabajos:   http://localhost/AplicacionesWeb/U3/U3Actividad7/mis_trabajos.php
Postulaciones:  http://localhost/AplicacionesWeb/U3/U3Actividad7/mis_postulaciones.php
Notificaciones: http://localhost/AplicacionesWeb/U3/U3Actividad7/ver_notificaciones.php
```

## Checklist de Instalación

- [ ] XAMPP/LAMPP iniciado
- [ ] Base de datos importada
- [ ] Test del sistema OK
- [ ] Login funciona con admin y usuario normal
- [ ] Se puede publicar un trabajo
- [ ] Admin puede aprobar/rechazar
- [ ] Se puede postular a trabajos
- [ ] Notificaciones funcionan
- [ ] Se pueden aceptar/rechazar candidatos
- [ ] Todas las páginas cargan correctamente
- [ ] (Opcional) PHPMailer instalado
- [ ] (Opcional) Emails configurados y funcionando

## Siguientes Pasos

1. ✅ Explorar todas las funcionalidades
2. ✅ Probar con diferentes usuarios
3. ✅ Revisar el flujo completo de un trabajo
4. ✅ Verificar todas las notificaciones
5. ✅ Documentar con capturas de pantalla
6. ✅ (Opcional) Configurar y probar emails

## Recursos Adicionales

- `README.md` - Documentación general
- `ARQUITECTURA.md` - Diagrama del sistema
- `INSTALACION_EMAIL.md` - Guía detallada de emails
- `test.php` - Verificador del sistema

## Soporte

Si encuentras algún problema:

1. Revisa el archivo `test.php`
2. Verifica los logs de Apache y MySQL
3. Consulta la documentación en los archivos MD
4. Revisa que todos los archivos estén en su lugar

## ¡Listo!

Tu sistema de Tablón de Trabajos está instalado y funcionando. 

**URLs importantes:**
- 🔐 Login: http://localhost/AplicacionesWeb/U3/U3Actividad7/login.php
- 🏠 Inicio: http://localhost/AplicacionesWeb/U3/U3Actividad7/index.php
- 🔧 Test: http://localhost/AplicacionesWeb/U3/U3Actividad7/test.php

¡Disfruta del sistema! 🎉
