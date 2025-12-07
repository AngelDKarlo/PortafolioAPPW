# 📑 ÍNDICE GENERAL DEL PROYECTO KAHOOT

## 🎯 INICIO RÁPIDO
**¿Primera vez aquí?** Comienza con estos archivos en orden:

1. 🚀 **[INICIO-RAPIDO.md](INICIO-RAPIDO.md)** - Guía de 5 minutos para empezar
2. 🌐 **[index.html](index.html)** - Abre en navegador: http://localhost/AplicacionesWeb/Kahoot/
3. 🎮 **Código de prueba:** `123456`

---

## 📚 DOCUMENTACIÓN

### Para Empezar
- 📖 **[README.md](README.md)** - Documentación completa del proyecto
- ⚡ **[INICIO-RAPIDO.md](INICIO-RAPIDO.md)** - Guía rápida de inicio
- 🗺️ **[MAPA.md](MAPA.md)** - Mapa de navegación de archivos

### Para Entender
- 📊 **[RESUMEN.md](RESUMEN.md)** - Resumen técnico ejecutivo
- ℹ️ **[INFO.md](INFO.md)** - Información importante del proyecto
- 📋 **[PRESENTACION.md](PRESENTACION.md)** - Presentación en diapositivas

### Para Verificar
- ✅ **[CHECKLIST.md](CHECKLIST.md)** - Lista de verificación completa
- 🔍 **[verificar.sh](verificar.sh)** - Script de verificación automática

---

## 🌐 PÁGINAS WEB (HTML)

### Principales
1. **[index.html](index.html)** - Página de inicio
   - Descripción: Pantalla principal con dos opciones
   - Acceso: http://localhost/AplicacionesWeb/Kahoot/

2. **[crear-kahoot.html](crear-kahoot.html)** - Crear cuestionario
   - Descripción: Formulario para crear kahoots
   - Funciones: Agregar preguntas, respuestas, generar código

3. **[unirse.html](unirse.html)** - Unirse con código
   - Descripción: Ingresar código y nombre
   - Funciones: Validar código, iniciar juego

4. **[juego.html](juego.html)** - Página del juego
   - Descripción: Jugar el kahoot
   - Funciones: Responder, temporizador, puntos

5. **[ayuda.html](ayuda.html)** - Centro de ayuda
   - Descripción: Ayuda visual e instrucciones
   - Acceso: http://localhost/AplicacionesWeb/Kahoot/ayuda.html

---

## 🎨 ESTILOS (CSS)

### css/styles.css
- 897 líneas de código CSS
- Diseño responsive
- Animaciones y transiciones
- Colores y gradientes
- Grid y Flexbox

**Secciones principales:**
- Estilos generales
- Página principal
- Botones
- Formularios
- Modal
- Juego
- Responsive

---

## ⚡ LÓGICA FRONTEND (JavaScript)

### js/crear-kahoot.js
- **Líneas:** ~180
- **Funciones:**
  - Agregar/eliminar preguntas
  - Validar formulario
  - Enviar a backend (AJAX)
  - Mostrar código generado

### js/unirse.js
- **Líneas:** ~80
- **Funciones:**
  - Validar código
  - Verificar existencia
  - Guardar en sessionStorage
  - Redirigir al juego

### js/juego.js
- **Líneas:** ~260
- **Funciones:**
  - Cargar preguntas
  - Mostrar preguntas
  - Temporizador
  - Verificar respuestas
  - Calcular puntos
  - Mostrar estadísticas

---

## 🔧 BACKEND (PHP)

### includes/config.php
- **Descripción:** Configuración y funciones comunes
- **Funciones:**
  - `generarCodigo()` - Genera código de 6 dígitos
  - `codigoExiste()` - Verifica si código existe
  - `generarCodigoUnico()` - Genera código único
  - `guardarDatos()` - Guarda JSON
  - `cargarDatos()` - Carga JSON
  - `limpiarEntrada()` - Sanitiza entrada
  - `responderJSON()` - Responde JSON

### php/crear-kahoot.php
- **Método:** POST
- **Función:** Crear un kahoot nuevo
- **Input:** JSON con título, descripción, preguntas
- **Output:** Código único de 6 dígitos

### php/validar-codigo.php
- **Método:** GET
- **Función:** Validar código de 6 dígitos
- **Input:** ?codigo=123456
- **Output:** Info básica del kahoot

### php/obtener-preguntas.php
- **Método:** GET
- **Función:** Obtener todas las preguntas
- **Input:** ?codigo=123456
- **Output:** Array de preguntas (sin indicar correctas)

### php/verificar-respuesta.php
- **Método:** POST
- **Función:** Verificar respuesta del jugador
- **Input:** JSON con código, pregunta_id, respuesta_id, tiempo
- **Output:** Correcta (bool) y puntos ganados

---

## 💾 DATOS (JSON)

### data/kahoot_123456.json
- **Descripción:** Kahoot de ejemplo
- **Código:** 123456
- **Título:** Cultura General - Demo
- **Preguntas:** 5

### data/kahoot_XXXXXX.json
- **Descripción:** Kahoots creados por usuarios
- **Formato:** JSON estructurado
- **Contenido:** Código, título, preguntas, respuestas

**Estructura:**
```json
{
  "codigo": "123456",
  "titulo": "Título",
  "descripcion": "Descripción",
  "preguntas": [...],
  "fecha_creacion": "2025-11-06 12:00:00",
  "total_preguntas": 5
}
```

---

## ⚙️ CONFIGURACIÓN

### .htaccess
- Configuración de Apache
- Protección de archivos JSON
- Tipos MIME
- Compresión
- Páginas de error

### .gitignore
- Archivos a ignorar en Git
- data/*.json
- Logs y temporales
- Archivos del sistema

### verificar.sh
- Script bash de verificación
- Verifica instalación
- Verifica archivos
- Verifica permisos
- Verifica servidor

---

## 📊 ESTADÍSTICAS DEL PROYECTO

```
Archivos Totales:        24
Archivos HTML:           5
Archivos CSS:            1
Archivos JavaScript:     3
Archivos PHP:            5
Archivos Markdown:       7
Archivos Config:         3

Líneas de Código:
- HTML:                  ~500
- CSS:                   ~900
- JavaScript:            ~600
- PHP:                   ~400
- Documentación:         ~2500
TOTAL:                   ~4900 líneas
```

---

## 🔍 BÚSQUEDA RÁPIDA

### ¿Quieres modificar...?

**Colores del diseño?**
→ `css/styles.css` (líneas 1-50)

**Tiempo por defecto?**
→ `crear-kahoot.html` (línea 58)
→ `js/juego.js` (variable tiempoRestante)

**Puntos base?**
→ `php/verificar-respuesta.php` (línea 50)

**Validaciones?**
→ `includes/config.php` (función limpiarEntrada)
→ Cada archivo `php/*.php`

**Mensajes de error?**
→ `js/*.js` (funciones alert/error)
→ `php/*.php` (función responderJSON)

**Textos de la interfaz?**
→ Archivos `*.html`

---

## 🌐 FLUJO DE NAVEGACIÓN

```
index.html (Inicio)
    │
    ├──> crear-kahoot.html
    │        │
    │        └──> Código generado
    │                 │
    │                 └──> Compartir código
    │
    └──> unirse.html
             │
             ├──> Ingresar código
             │
             └──> juego.html
                      │
                      ├──> Jugar preguntas
                      │
                      └──> Estadísticas finales
                               │
                               └──> index.html (Volver)
```

---

## 🔗 ENLACES IMPORTANTES

### Local
```
Principal:  http://localhost/AplicacionesWeb/Kahoot/
Crear:      http://localhost/AplicacionesWeb/Kahoot/crear-kahoot.html
Unirse:     http://localhost/AplicacionesWeb/Kahoot/unirse.html
Juego:      http://localhost/AplicacionesWeb/Kahoot/juego.html
Ayuda:      http://localhost/AplicacionesWeb/Kahoot/ayuda.html
```

### APIs
```
Crear:      POST php/crear-kahoot.php
Validar:    GET  php/validar-codigo.php?codigo=123456
Preguntas:  GET  php/obtener-preguntas.php?codigo=123456
Verificar:  POST php/verificar-respuesta.php
```

---

## 📖 ORDEN DE LECTURA RECOMENDADO

### Día 1: Inicio Rápido (30 min)
1. INICIO-RAPIDO.md
2. Probar con código 123456
3. Crear un kahoot

### Día 2: Documentación (2 horas)
4. README.md completo
5. MAPA.md
6. INFO.md

### Día 3: Código (4 horas)
7. index.html
8. css/styles.css
9. js/*.js
10. php/*.php

### Día 4: Verificación (1 hora)
11. CHECKLIST.md
12. Ejecutar verificar.sh
13. Probar todas las funciones

### Día 5: Preparación (1 hora)
14. PRESENTACION.md
15. Practicar demostración
16. Preparar preguntas

---

## 🎯 CASOS DE USO

### Usuario Final
1. Abrir index.html
2. Clic en opción deseada
3. Seguir instrucciones

### Desarrollador
1. Abrir editor de código
2. Consultar MAPA.md
3. Editar archivos necesarios
4. Probar cambios

### Profesor Evaluador
1. Leer README.md
2. Ejecutar verificar.sh
3. Probar con código 123456
4. Revisar código fuente

---

## 🛠️ COMANDOS ÚTILES

```bash
# Iniciar XAMPP
sudo /opt/lampp/lampp start

# Detener XAMPP
sudo /opt/lampp/lampp stop

# Dar permisos
chmod 777 /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/

# Verificar sistema
/opt/lampp/htdocs/AplicacionesWeb/Kahoot/verificar.sh

# Ver kahoots guardados
ls /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/

# Limpiar kahoots
rm /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/*.json

# Ver logs de Apache
tail -f /opt/lampp/logs/error_log

# Ver logs de PHP
tail -f /opt/lampp/logs/php_error_log
```

---

## 🎓 PARA APRENDER

### HTML
- index.html (estructura)
- crear-kahoot.html (formularios)
- juego.html (elementos dinámicos)

### CSS
- css/styles.css (todo)

### JavaScript
- js/crear-kahoot.js (validaciones, AJAX)
- js/unirse.js (fetch API)
- js/juego.js (temporizadores, lógica)

### PHP
- includes/config.php (funciones)
- php/crear-kahoot.php (POST)
- php/validar-codigo.php (GET)
- php/verificar-respuesta.php (lógica)

---

## 🏆 CHECKLIST FINAL

### Antes de Entregar
- [ ] Todo funciona correctamente
- [ ] No hay errores en consola
- [ ] Documentación completa
- [ ] Código comentado
- [ ] verificar.sh pasa todos los checks
- [ ] Probado con código 123456
- [ ] Creado al menos un kahoot propio
- [ ] Jugado al menos una vez

---

## 📞 AYUDA

### Primera Ayuda
→ **ayuda.html** en el navegador

### Segunda Ayuda
→ **INICIO-RAPIDO.md** para problemas comunes

### Tercera Ayuda
→ **README.md** para información técnica

### Cuarta Ayuda
→ **F12** en navegador → Consola

### Quinta Ayuda
→ **verificar.sh** para diagnóstico

---

## 🎉 ¡ÉXITO!

Has completado la revisión del índice.

**Siguiente paso:**
1. Si es tu primera vez → Abre **INICIO-RAPIDO.md**
2. Si quieres entender → Abre **README.md**
3. Si quieres verificar → Ejecuta **verificar.sh**
4. Si quieres jugar → Abre **index.html** en navegador

**¡Disfruta del proyecto Kahoot! 🎮**

---

*Índice actualizado: Noviembre 2025*
