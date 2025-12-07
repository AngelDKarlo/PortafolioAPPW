# 🎯 Guía Rápida de Uso

## 🚀 Inicio Rápido (3 minutos)

### 1️⃣ Importar Base de Datos
```bash
# En phpMyAdmin: Importar → database.sql
# O desde terminal:
mysql -u root -p < database.sql
```

### 2️⃣ Abrir el Sistema
```
http://localhost/AplicacionesWeb/U3/U3Actividad7/login.php
```

### 3️⃣ Probar como Admin
```
Email: admin@tablon.com
Password: admin123
```

## 📖 Tutorial: Flujo Completo en 5 Pasos

### Paso 1: Publicar un Trabajo (Como Usuario)

1. Login con: `juan@example.com` / `123456`
2. Click en **"+ Publicar"**
3. Llenar formulario:
   - Título: "Desarrollador Web"
   - Descripción: "Buscamos desarrollador..."
   - Ubicación: "Remoto"
   - Salario: "$20,000 MXN"
   - Tipo: "Tiempo Completo"
4. Click **"Publicar Trabajo"**
5. ✅ Trabajo creado (estado: PENDIENTE)

### Paso 2: Aprobar Trabajo (Como Admin)

1. Cerrar sesión
2. Login con: `admin@tablon.com` / `admin123`
3. Click en **"🛡️ Admin"**
4. Ver trabajo pendiente
5. Click **"✓ Aprobar"**
6. ✅ Trabajo aprobado
7. 🔔 Juan recibe notificación

### Paso 3: Postularse (Como Otro Usuario)

1. Cerrar sesión
2. Login con: `maria@example.com` / `123456`
3. Ver tablón (página principal)
4. Click en el trabajo "Desarrollador Web"
5. Escribir mensaje: "Me interesa mucho..."
6. Click **"Enviar Postulación"**
7. ✅ Postulación enviada
8. 🔔 Juan recibe notificación

### Paso 4: Revisar Candidatos (Como Publicador)

1. Cerrar sesión
2. Login con: `juan@example.com` / `123456`
3. Ver notificación de nueva postulación
4. Click en **"Mis Trabajos"**
5. Click **"Ver Candidatos"**
6. Ver mensaje de María
7. Click **"✓ Aceptar"**
8. ✅ Candidato aceptado
9. 🔔 María recibe notificación

### Paso 5: Ver Resultado (Como Candidato)

1. Cerrar sesión
2. Login con: `maria@example.com` / `123456`
3. Ver notificación (🔔 con número)
4. Click en **"Notificaciones"**
5. Ver: "¡Felicidades! Tu postulación... ha sido aceptada"
6. ✅ Proceso completo

## 🎨 Páginas Principales

### 🏠 Inicio (`index.php`)
```
- Ver todos los trabajos aprobados
- Filtrar por tipo
- Buscar por palabras clave
- Click para ver detalle
```

### 📝 Publicar (`publicar_trabajo.php`)
```
- Formulario completo
- Todos los campos
- Validación automática
- Queda pendiente de aprobación
```

### 👀 Ver Trabajo (`ver_trabajo.php`)
```
- Detalle completo
- Información del publicador
- Formulario de postulación
- No se puede postular dos veces
```

### 📋 Mis Trabajos (`mis_trabajos.php`)
```
- Trabajos que publiqué
- Ver estado (pendiente/aprobado/rechazado)
- Ver candidatos
- Aceptar/rechazar
```

### 📬 Mis Postulaciones (`mis_postulaciones.php`)
```
- Trabajos a los que me postulé
- Ver estado (pendiente/aceptado/rechazado)
- Tabs para filtrar
- Mi mensaje enviado
```

### 🔔 Notificaciones (`ver_notificaciones.php`)
```
- Todas las notificaciones
- Contador de no leídas
- Marcar como leída
- Marcar todas como leídas
```

### 🛡️ Admin (`admin.php`)
```
- Solo para administradores
- Ver trabajos pendientes
- Aprobar/rechazar
- Estadísticas del sistema
```

## ⚡ Atajos de Teclado

Ninguno implementado por defecto, pero puedes navegar con:
- `Tab` para moverse entre campos
- `Enter` para enviar formularios
- `Escape` para cerrar (navegador)

## 🎭 Perfiles de Prueba

### Admin
```
Nombre: Administrador
Email: admin@tablon.com
Pass: admin123
Puede: TODO + aprobar trabajos
```

### Usuario 1
```
Nombre: Juan Pérez
Email: juan@example.com
Pass: 123456
Puede: Publicar, postularse
```

### Usuario 2
```
Nombre: María García
Email: maria@example.com
Pass: 123456
Puede: Publicar, postularse
```

### Usuario 3
```
Nombre: Carlos López
Email: carlos@example.com
Pass: 123456
Puede: Publicar, postularse
```

## 💡 Tips y Trucos

### ✅ Buenas Prácticas

1. **Como Publicador**
   - Escribe descripciones claras
   - Incluye ubicación y salario
   - Revisa candidatos regularmente
   - Responde rápido (acepta/rechaza)

2. **Como Candidato**
   - Lee bien la descripción del trabajo
   - Escribe mensajes personalizados
   - Revisa notificaciones frecuentemente
   - Mantén tus postulaciones organizadas

3. **Como Admin**
   - Revisa trabajos pendientes diariamente
   - Rechaza contenido inapropiado
   - Mantén el tablón limpio

### 🚫 Restricciones del Sistema

- ❌ No puedes postularte al mismo trabajo dos veces
- ❌ No puedes postularte a tu propio trabajo
- ❌ Solo admin puede aprobar trabajos
- ❌ Solo el publicador puede gestionar candidatos
- ❌ Solo trabajos aprobados son visibles

## 🔍 Funciones de Búsqueda

### En el Tablón
```
Buscar por:
- Título del trabajo
- Descripción
- Ubicación

Filtrar por:
- Tiempo Completo
- Medio Tiempo
- Freelance
- Prácticas
```

### En Mis Postulaciones
```
Tabs:
- Todas
- Pendientes
- Aceptadas
- Rechazadas
```

## 🔔 Sistema de Notificaciones

### Tipos
1. 👤 Nueva postulación → Para publicador
2. ✅ Trabajo aprobado → Para publicador
3. ❌ Trabajo rechazado → Para publicador
4. 🎉 Postulación aceptada → Para candidato
5. 📋 Postulación rechazada → Para candidato

### Dónde aparecen
- **Navbar**: Contador con número de no leídas
- **Centro de notificaciones**: Listado completo
- **Email**: Si está configurado (opcional)

## 📧 Configurar Emails (Opcional)

### Rápido
```php
// En config.php cambiar:
define('SMTP_USER', 'tu_email@gmail.com');
define('SMTP_PASS', 'tu_password_app');
define('ENABLE_EMAIL_NOTIFICATIONS', true);
```

### Detallado
Ver archivo: `INSTALACION_EMAIL.md`

## 🐛 Solución Rápida de Problemas

### No puedo iniciar sesión
→ Verifica que importaste `database.sql`
→ Usa las credenciales correctas

### Página en blanco
→ Revisa que Apache y MySQL estén corriendo
→ Verifica la configuración en `config.php`

### No veo trabajos
→ Deben estar APROBADOS por admin
→ Login como admin y aprueba algunos

### No recibo notificaciones
→ Las notificaciones en app siempre funcionan
→ Los emails son opcionales (necesitan configuración)

### Error de base de datos
→ Importa `database.sql` en phpMyAdmin
→ Verifica credenciales en `config.php`

## 📱 Uso en Móvil

El sistema es **responsive** y funciona perfectamente en:
- 📱 Smartphones (iOS, Android)
- 📱 Tablets
- 💻 Laptops
- 🖥️ Desktops

## ⏱️ Tiempo Estimado de Uso

- **Primera vez**: 5-10 minutos (explorar todo)
- **Publicar trabajo**: 2 minutos
- **Postularse**: 1 minuto
- **Revisar candidatos**: 2-3 minutos
- **Aprobar como admin**: 30 segundos por trabajo

## 🎓 Escenarios de Demostración

### Escenario 1: Empresa busca empleado
1. Login como empresa (usuario normal)
2. Publicar trabajo
3. Esperar aprobación de admin
4. Recibir postulaciones
5. Revisar candidatos
6. Aceptar al mejor

### Escenario 2: Usuario busca trabajo
1. Login como candidato
2. Buscar trabajos
3. Filtrar por tipo
4. Ver detalles
5. Postularse con mensaje
6. Esperar respuesta
7. Ver notificación

### Escenario 3: Administrador modera
1. Login como admin
2. Ver tablero con estadísticas
3. Revisar trabajos pendientes
4. Aprobar los válidos
5. Rechazar los inapropiados
6. Ver que usuarios reciben notificaciones

## 📊 Interpretar Estados

### Estados de Trabajo
- 🟡 **Pendiente**: Esperando aprobación de admin
- 🟢 **Aprobado**: Visible en el tablón
- 🔴 **Rechazado**: No visible, no cumple requisitos

### Estados de Postulación
- 🟡 **Pendiente**: El publicador no ha decidido
- 🟢 **Aceptado**: ¡Felicidades! Fuiste seleccionado
- 🔴 **Rechazado**: No fuiste seleccionado esta vez

## 🎯 Objetivos por Rol

### Como Usuario
- ✅ Publicar al menos 1 trabajo
- ✅ Postularse a 2-3 trabajos
- ✅ Revisar notificaciones
- ✅ Gestionar candidatos

### Como Admin
- ✅ Aprobar trabajos válidos
- ✅ Rechazar contenido inapropiado
- ✅ Mantener el sistema organizado
- ✅ Verificar estadísticas

## 🚀 Siguiente Nivel

Una vez dominado lo básico:
1. Configura emails para notificaciones automáticas
2. Explora todas las páginas del sistema
3. Prueba todos los flujos posibles
4. Revisa el código fuente para aprender
5. Lee la documentación técnica en `ARQUITECTURA.md`

## 📚 Documentación Completa

- `README.md` - Documentación general
- `INSTALACION.md` - Guía de instalación
- `INSTALACION_EMAIL.md` - Configurar emails
- `ARQUITECTURA.md` - Diagramas técnicos
- `INDICE.md` - Índice completo

## ✨ ¡Disfruta el Sistema!

Ya estás listo para usar el Tablón de Trabajos. 

**¿Dudas?** Consulta los archivos de documentación.

**¿Problemas?** Ejecuta `test.php` para diagnóstico.

🎉 **¡Buena suerte!**
