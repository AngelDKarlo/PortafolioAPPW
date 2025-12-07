# 🗺️ MAPA DEL PROYECTO - Navegación Rápida

## 📂 Estructura Visual

```
Kahoot/
│
├── 🏠 PÁGINAS WEB (HTML)
│   ├── index.html              ← INICIO AQUÍ (Página principal)
│   ├── crear-kahoot.html       ← Crear un nuevo Kahoot
│   ├── unirse.html             ← Unirse con código
│   ├── juego.html              ← Página del juego
│   └── ayuda.html              ← Centro de ayuda
│
├── 🎨 ESTILOS (CSS)
│   └── css/
│       └── styles.css          ← Todos los estilos (990+ líneas)
│
├── ⚡ LÓGICA FRONTEND (JavaScript)
│   └── js/
│       ├── crear-kahoot.js     ← Lógica para crear
│       ├── unirse.js           ← Lógica para unirse
│       └── juego.js            ← Lógica del juego
│
├── 🔧 BACKEND (PHP)
│   ├── php/
│   │   ├── crear-kahoot.php        ← API: Crear kahoot
│   │   ├── validar-codigo.php      ← API: Validar código
│   │   ├── obtener-preguntas.php   ← API: Obtener preguntas
│   │   └── verificar-respuesta.php ← API: Verificar respuestas
│   └── includes/
│       └── config.php          ← Configuración común
│
├── 💾 DATOS (JSON)
│   └── data/
│       └── kahoot_123456.json  ← Ejemplo de kahoot
│       └── (más kahoots aquí...)
│
├── 📚 DOCUMENTACIÓN
│   ├── README.md               ← Documentación completa
│   ├── INICIO-RAPIDO.md        ← Guía rápida
│   ├── RESUMEN.md              ← Resumen del proyecto
│   └── MAPA.md                 ← Este archivo
│
└── ⚙️ CONFIGURACIÓN
    ├── .htaccess               ← Configuración Apache
    └── .gitignore              ← Git ignore
```

---

## 🔍 ¿Qué Archivo Necesito?

### 🎯 Si quieres...

**Ver la página principal**
→ Abre: `index.html`

**Crear un kahoot**
→ Abre: `crear-kahoot.html`
→ JavaScript: `js/crear-kahoot.js`
→ Backend: `php/crear-kahoot.php`

**Unirte a un juego**
→ Abre: `unirse.html`
→ JavaScript: `js/unirse.js`
→ Backend: `php/validar-codigo.php`

**Jugar**
→ Abre: `juego.html`
→ JavaScript: `js/juego.js`
→ Backend: `php/obtener-preguntas.php`, `php/verificar-respuesta.php`

**Modificar colores o diseño**
→ Edita: `css/styles.css`

**Cambiar lógica del frontend**
→ Edita: `js/*.js` (el archivo correspondiente)

**Cambiar lógica del backend**
→ Edita: `php/*.php` (el archivo correspondiente)

**Ver un kahoot guardado**
→ Abre: `data/kahoot_CODIGO.json`

**Entender el proyecto**
→ Lee: `README.md` (completo)

**Empezar rápido**
→ Lee: `INICIO-RAPIDO.md`

**Ver resumen técnico**
→ Lee: `RESUMEN.md`

---

## 🚦 Flujo del Sistema

### 📝 Crear Kahoot

```
Usuario                          Frontend                Backend
   |                                |                       |
   |---> Abre crear-kahoot.html     |                       |
   |                                |                       |
   |---> Llena formulario           |                       |
   |                                |                       |
   |---> Clic "Crear"              |                       |
   |                                |                       |
   |                                |---> POST datos        |
   |                                |       (AJAX)          |
   |                                |                       |
   |                                |               crear-kahoot.php
   |                                |               Genera código
   |                                |               Guarda JSON
   |                                |                       |
   |                                |<--- Responde código   |
   |                                |                       |
   |<--- Muestra código            |                       |
```

### 🎮 Jugar Kahoot

```
Usuario                          Frontend                Backend
   |                                |                       |
   |---> Abre unirse.html          |                       |
   |                                |                       |
   |---> Ingresa código            |                       |
   |                                |                       |
   |                                |---> Valida código     |
   |                                |                       |
   |                                |             validar-codigo.php
   |                                |                       |
   |                                |<--- Responde OK       |
   |                                |                       |
   |---> Ingresa nombre            |                       |
   |                                |                       |
   |---> Inicia juego (juego.html) |                       |
   |                                |                       |
   |                                |---> Obtiene preguntas |
   |                                |                       |
   |                                |         obtener-preguntas.php
   |                                |                       |
   |                                |<--- Envía preguntas   |
   |                                |                       |
   |<--- Muestra pregunta 1        |                       |
   |                                |                       |
   |---> Selecciona respuesta      |                       |
   |                                |                       |
   |                                |---> Verifica respuesta|
   |                                |                       |
   |                                |       verificar-respuesta.php
   |                                |                       |
   |                                |<--- Envía resultado   |
   |                                |                       |
   |<--- Muestra resultado         |                       |
   |                                |                       |
   |<--- Siguiente pregunta...     |                       |
```

---

## 📊 Comunicación de Archivos

### index.html
```
Usa: css/styles.css
Enlaza a: crear-kahoot.html, unirse.html, ayuda.html
```

### crear-kahoot.html
```
Usa: css/styles.css, js/crear-kahoot.js
JS se comunica con: php/crear-kahoot.php
```

### unirse.html
```
Usa: css/styles.css, js/unirse.js
JS se comunica con: php/validar-codigo.php
Redirige a: juego.html
```

### juego.html
```
Usa: css/styles.css, js/juego.js
JS se comunica con: 
  - php/obtener-preguntas.php
  - php/verificar-respuesta.php
```

### Todos los archivos PHP
```
Incluyen: includes/config.php
Trabajan con: data/*.json
Responden: JSON
```

---

## 🎨 Guía de Estilos CSS

### Clases Principales

```css
/* Contenedores */
.container              → Contenedor principal
.form-container         → Formulario
.join-container         → Unirse
.game-container         → Juego

/* Botones */
.btn                    → Botón base
.btn-primary            → Botón morado
.btn-secondary          → Botón rosa
.btn-cancel             → Botón gris
.btn-create             → Botón verde

/* Tarjetas */
.action-card            → Tarjeta de acción
.join-card              → Tarjeta de unirse
.question-item          → Ítem de pregunta

/* Modal */
.modal                  → Modal base
.modal-content          → Contenido del modal
.modal-actions          → Acciones del modal

/* Juego */
.answer-btn             → Botón de respuesta
.answer-red/blue/yellow/green → Colores
.result-screen          → Pantalla de resultado
.final-screen           → Pantalla final
```

---

## 🔑 Variables y Constantes Importantes

### JavaScript

#### crear-kahoot.js
```javascript
preguntas = []           // Array de preguntas
preguntaActualEditando   // Índice de pregunta en edición
```

#### unirse.js
```javascript
kahootData              // Datos del kahoot validado
```

#### juego.js
```javascript
codigo                  // Código del kahoot
nombreJugador           // Nombre del jugador
preguntas               // Array de preguntas
preguntaActual          // Índice de pregunta actual
puntuacionTotal         // Puntos acumulados
respuestasCorrectas     // Contador de aciertos
tiempoRestante          // Segundos restantes
```

### PHP (config.php)

```php
DATA_DIR                // Carpeta de datos
generarCodigo()         // Genera código 6 dígitos
codigoExiste()          // Verifica si código existe
generarCodigoUnico()    // Genera código único
guardarDatos()          // Guarda JSON
cargarDatos()           // Carga JSON
limpiarEntrada()        // Sanitiza entrada
responderJSON()         // Responde JSON
```

---

## 🔧 Endpoints API

### POST /php/crear-kahoot.php
```json
Request:
{
  "titulo": "string",
  "descripcion": "string",
  "preguntas": [...]
}

Response:
{
  "success": true,
  "message": "string",
  "data": {
    "codigo": "123456"
  }
}
```

### GET /php/validar-codigo.php?codigo=123456
```json
Response:
{
  "success": true,
  "data": {
    "codigo": "123456",
    "titulo": "string",
    "descripcion": "string",
    "total_preguntas": 5
  }
}
```

### GET /php/obtener-preguntas.php?codigo=123456
```json
Response:
{
  "success": true,
  "data": {
    "titulo": "string",
    "preguntas": [...]
  }
}
```

### POST /php/verificar-respuesta.php
```json
Request:
{
  "codigo": "123456",
  "pregunta_id": 1,
  "respuesta_id": 2,
  "tiempo_restante": 25
}

Response:
{
  "success": true,
  "data": {
    "correcta": true,
    "puntos": 1833,
    "respuesta_correcta": 2
  }
}
```

---

## 📖 Orden de Lectura Recomendado

### Para Empezar
1. `INICIO-RAPIDO.md` → Guía rápida de 5 minutos
2. `ayuda.html` → Ayuda visual en el navegador

### Para Entender
3. `README.md` → Documentación completa
4. `RESUMEN.md` → Resumen técnico
5. `MAPA.md` → Este archivo

### Para Programar
6. `index.html` → Estructura básica
7. `css/styles.css` → Estilos y diseño
8. `js/*.js` → Lógica del cliente
9. `php/*.php` → Lógica del servidor

---

## 🎯 Puntos de Entrada

### Para el Usuario Final
```
http://localhost/AplicacionesWeb/Kahoot/
```

### Para Desarrollo
- HTML: Cualquier archivo `.html`
- CSS: `css/styles.css`
- JS: `js/[nombre].js`
- PHP: No se accede directamente (solo vía AJAX)

### Para Datos
- Ver kahoots: `data/kahoot_*.json`
- Código de ejemplo: `123456`

---

## 🚀 Comandos Esenciales

```bash
# Iniciar servidor
sudo /opt/lampp/lampp start

# Detener servidor
sudo /opt/lampp/lampp stop

# Ver kahoots
ls /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/

# Limpiar kahoots
rm /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/*.json

# Ver logs
tail -f /opt/lampp/logs/error_log
```

---

## 💡 Tips de Navegación

1. **Empezar:** Abre `index.html` en el navegador
2. **Crear:** Usa la interfaz web para crear un kahoot
3. **Probar:** Usa código `123456` para probar
4. **Modificar:** Edita CSS para cambiar colores
5. **Extender:** Agrega nuevas funciones en JS
6. **Depurar:** Usa F12 para ver la consola
7. **Entender:** Lee los comentarios en el código

---

## 📞 Necesitas Ayuda?

1. **En el navegador:** Abre `ayuda.html`
2. **Guía rápida:** Lee `INICIO-RAPIDO.md`
3. **Documentación:** Lee `README.md`
4. **Resumen:** Lee `RESUMEN.md`
5. **Consola:** Presiona F12 en el navegador

---

**¡Disfruta explorando el proyecto! 🎉**
