# 🎮 Sistema Kahoot - Proyecto Educativo

## 📋 Descripción del Proyecto

Este es un sistema de cuestionarios interactivos tipo Kahoot, desarrollado completamente con tecnologías web. El proyecto permite crear cuestionarios personalizados, compartirlos mediante códigos únicos, y que múltiples jugadores participen respondiendo preguntas con un sistema de puntuación basado en velocidad y precisión.

## 🚀 Tecnologías Utilizadas

- **HTML5**: Estructura de las páginas web
- **CSS3**: Diseño y estilos visuales (gradientes, animaciones, responsive design)
- **JavaScript (ES6+)**: Lógica del cliente, interactividad
- **PHP 7.4+**: Backend y procesamiento del servidor
- **AJAX (Fetch API)**: Comunicación asíncrona cliente-servidor
- **JSON**: Almacenamiento de datos

## 📁 Estructura del Proyecto

```
Kahoot/
│
├── index.html              # Página principal (inicio)
├── crear-kahoot.html       # Página para crear cuestionarios
├── unirse.html             # Página para unirse con código
├── juego.html              # Página del juego interactivo
│
├── css/
│   └── styles.css          # Todos los estilos del proyecto
│
├── js/
│   ├── crear-kahoot.js     # Lógica para crear kahoots
│   ├── unirse.js           # Lógica para unirse a un kahoot
│   └── juego.js            # Lógica del juego (preguntas, puntuación)
│
├── php/
│   ├── crear-kahoot.php    # API para crear un kahoot
│   ├── validar-codigo.php  # API para validar códigos
│   ├── obtener-preguntas.php    # API para obtener preguntas
│   └── verificar-respuesta.php  # API para verificar respuestas
│
├── includes/
│   └── config.php          # Configuración y funciones comunes
│
├── data/                   # Carpeta donde se guardan los kahoots (JSON)
│   └── (archivos generados automáticamente)
│
└── README.md              # Este archivo
```

## 🎯 Características Principales

### 1. **Crear Kahoot**
- Formulario intuitivo para agregar título y descripción
- Sistema de preguntas con modal interactivo
- Hasta 4 respuestas por pregunta (cada una con color distintivo)
- Selección de respuestas correctas (pueden ser múltiples)
- Configuración de tiempo límite por pregunta (20, 30, 60, 90 segundos)
- Generación automática de código único de 6 dígitos
- Visualización previa de preguntas agregadas
- Opción para eliminar preguntas

### 2. **Unirse con Código**
- Validación de código en tiempo real
- Verificación de existencia del kahoot
- Ingreso de nombre de jugador
- Información del kahoot antes de comenzar

### 3. **Sistema de Juego**
- Temporizador visual con barra de progreso
- Contador de preguntas
- Respuestas con formas geométricas distintivas:
  - 🔺 Triángulo (Rojo)
  - ⬡ Hexágono (Azul)
  - ⚫ Círculo (Amarillo)
  - ⬛ Cuadrado (Verde)
- Sistema de puntuación:
  - **1000 puntos base** por respuesta correcta
  - **Hasta 1000 puntos bonus** por velocidad
  - **0 puntos** por respuesta incorrecta
- Retroalimentación inmediata (correcta/incorrecta)
- Pantalla de resultado entre preguntas
- Estadísticas finales:
  - Puntuación total
  - Respuestas correctas
  - Porcentaje de precisión

## 🔧 Instalación y Configuración

### Requisitos Previos
- XAMPP (o LAMP/WAMP/MAMP)
- PHP 7.4 o superior
- Navegador web moderno (Chrome, Firefox, Edge, Safari)

### Pasos de Instalación

1. **Descargar/Clonar el proyecto**
   ```bash
   cd /opt/lampp/htdocs/AplicacionesWeb/
   # El proyecto ya está en la carpeta Kahoot/
   ```

2. **Verificar permisos**
   ```bash
   chmod 755 -R Kahoot/
   chmod 777 Kahoot/data/
   ```

3. **Iniciar XAMPP**
   ```bash
   sudo /opt/lampp/lampp start
   ```

4. **Acceder al proyecto**
   - Abrir navegador
   - Ir a: `http://localhost/AplicacionesWeb/Kahoot/`

## 📖 Cómo Usar el Sistema

### Para Crear un Kahoot:

1. Desde la página principal, clic en **"Crear Kahoot"**
2. Ingresar título y descripción (opcional)
3. Clic en **"+ Agregar Pregunta"**
4. En el modal:
   - Escribir la pregunta
   - Llenar al menos 2 respuestas
   - Marcar cuál(es) son correctas
   - Seleccionar tiempo límite
   - Clic en **"Guardar Pregunta"**
5. Repetir para agregar más preguntas
6. Clic en **"Crear Kahoot"**
7. Se generará un código de 6 dígitos → ¡Compartirlo con los jugadores!

### Para Jugar:

1. Desde la página principal, clic en **"Unirse con Código"**
2. Ingresar el código de 6 dígitos
3. Si es válido, escribir tu nombre
4. Clic en **"Comenzar Juego"**
5. Responder las preguntas lo más rápido posible
6. Ver tu puntuación final y estadísticas

## 💡 Conceptos Técnicos Explicados

### 1. **AJAX con Fetch API**
```javascript
// Ejemplo de cómo se envían datos al servidor
const response = await fetch('php/crear-kahoot.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(datos)
});
const result = await response.json();
```
**¿Qué hace?** Envía datos al servidor sin recargar la página.

### 2. **Almacenamiento en JSON**
Los kahoots se guardan como archivos JSON en `data/`:
```json
{
  "codigo": "123456",
  "titulo": "Historia de México",
  "preguntas": [...]
}
```
**¿Por qué JSON?** Es simple, no requiere base de datos MySQL.

### 3. **SessionStorage**
```javascript
sessionStorage.setItem('kahoot_codigo', codigo);
```
**¿Qué hace?** Guarda datos temporalmente en el navegador para pasarlos entre páginas.

### 4. **Sistema de Puntuación**
```php
$puntos = 1000 + round(($tiempoRestante / $tiempoTotal) * 1000);
```
**Cómo funciona:**
- Si respondes en 30/30 segundos: 1000 + 1000 = **2000 puntos**
- Si respondes en 15/30 segundos: 1000 + 500 = **1500 puntos**
- Si respondes en 0/30 segundos: 1000 + 0 = **1000 puntos**

### 5. **Generación de Código Único**
```php
function generarCodigoUnico() {
    do {
        $codigo = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    } while (codigoExiste($codigo));
    return $codigo;
}
```
**¿Qué hace?** Genera números aleatorios hasta encontrar uno que no exista.

## 🎨 Diseño y UX

### Colores Principales:
- **Primario**: Gradiente morado (#667eea → #764ba2)
- **Secundario**: Gradiente rosa (#f093fb → #f5576c)
- **Respuestas**: Rojo, Azul, Amarillo, Verde (estilo Kahoot original)

### Animaciones:
- Transiciones suaves en botones (hover)
- Animación de "pulso" para respuestas correctas
- Animación de "shake" para respuestas incorrectas
- Barra de temporizador con cambio de color

### Responsive Design:
- Funciona en desktop, tablets y móviles
- Grid adaptativo que se ajusta al tamaño de pantalla

## 🔐 Seguridad

### Medidas Implementadas:
1. **Sanitización de entradas**: Todas las entradas se limpian con `htmlspecialchars()`
2. **Validación de datos**: Se valida formato y contenido tanto en cliente como servidor
3. **Verificación de códigos**: Solo se puede jugar con códigos válidos
4. **Sin base de datos SQL**: Evita inyecciones SQL

### Limitaciones de Seguridad:
- Los archivos JSON son accesibles si se conoce el código
- No hay autenticación de usuarios
- No hay protección contra fuerza bruta

## 🐛 Solución de Problemas

### Problema: "Error al crear el Kahoot"
**Solución**: Verificar permisos de la carpeta `data/`
```bash
chmod 777 Kahoot/data/
```

### Problema: "El código no existe"
**Solución**: 
- Verificar que el código esté escrito correctamente
- Asegurarse de que el archivo existe en `data/kahoot_CODIGO.json`

### Problema: No se cargan los estilos
**Solución**: Verificar rutas relativas en HTML
```html
<link rel="stylesheet" href="css/styles.css">
```

### Problema: AJAX no funciona
**Solución**: 
- Verificar que XAMPP esté corriendo
- Abrir la consola del navegador (F12) para ver errores
- Verificar que las rutas PHP sean correctas

## 📚 Recursos de Aprendizaje

### Para entender mejor el proyecto:

1. **HTML**: https://developer.mozilla.org/es/docs/Web/HTML
2. **CSS**: https://developer.mozilla.org/es/docs/Web/CSS
3. **JavaScript**: https://developer.mozilla.org/es/docs/Web/JavaScript
4. **PHP**: https://www.php.net/manual/es/
5. **Fetch API**: https://developer.mozilla.org/es/docs/Web/API/Fetch_API
6. **JSON**: https://www.json.org/json-es.html

## 🎓 Conceptos Clave para el Profesor

### Arquitectura Cliente-Servidor:
- **Cliente (Frontend)**: HTML, CSS, JavaScript
- **Servidor (Backend)**: PHP
- **Comunicación**: AJAX (Fetch API)
- **Datos**: JSON

### Patrón MVC Simplificado:
- **Vista**: Archivos HTML
- **Controlador**: Archivos PHP en `php/`
- **Modelo**: Archivos JSON en `data/`

### Flujo de Datos:
1. Usuario interactúa con HTML
2. JavaScript captura la acción
3. AJAX envía datos a PHP
4. PHP procesa y guarda/lee JSON
5. PHP responde a JavaScript
6. JavaScript actualiza la interfaz

## 📝 Posibles Mejoras Futuras

- [ ] Base de datos MySQL en lugar de JSON
- [ ] Sistema de autenticación de usuarios
- [ ] Sala de espera con lista de jugadores
- [ ] Juego multijugador en tiempo real (WebSockets)
- [ ] Ranking global de puntuaciones
- [ ] Exportar/Importar kahoots
- [ ] Imágenes en preguntas
- [ ] Categorías de kahoots
- [ ] Compartir en redes sociales

## 👨‍💻 Créditos

**Proyecto desarrollado para**: Clase de Aplicaciones Web  
**Objetivo**: Demostrar integración de HTML, CSS, JavaScript, PHP y AJAX  
**Inspiración**: Kahoot! (plataforma educativa)

## 📄 Licencia

Este proyecto es de uso educativo. Libre para modificar y aprender.

---

**¡Diviértete aprendiendo con Kahoot! 🎉**
