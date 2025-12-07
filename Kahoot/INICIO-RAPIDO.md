# 🚀 Guía Rápida de Inicio

## ⚡ Inicio Rápido

### 1. Iniciar XAMPP
```bash
sudo /opt/lampp/lampp start
```

### 2. Abrir en el navegador
```
http://localhost/AplicacionesWeb/Kahoot/
```

### 3. Crear tu primer Kahoot

#### Opción A: Crear manualmente
1. Clic en "Crear Kahoot"
2. Título: "Mi Primer Quiz"
3. Agregar pregunta:
   - Pregunta: "¿Cuál es la capital de México?"
   - Respuestas: Ciudad de México ✓, Guadalajara, Monterrey, Cancún
   - Tiempo: 30 segundos
4. Clic en "Crear Kahoot"
5. Guardar el código que te dan

#### Opción B: Kahoot de ejemplo
Puedes usar este código de prueba si ejecutas el script de abajo: **123456**

### 4. Jugar
1. Clic en "Unirse con Código"
2. Ingresar el código
3. Escribir tu nombre
4. ¡Jugar!

## 🎯 Kahoot de Ejemplo

Para crear un kahoot de prueba automáticamente, puedes crear este archivo en `data/`:

**Archivo**: `data/kahoot_123456.json`

```json
{
    "codigo": "123456",
    "titulo": "Cultura General",
    "descripcion": "Kahoot de ejemplo para probar el sistema",
    "preguntas": [
        {
            "pregunta": "¿Cuál es la capital de Francia?",
            "respuestas": [
                {"id": 1, "texto": "París", "correcta": true},
                {"id": 2, "texto": "Londres", "correcta": false},
                {"id": 3, "texto": "Berlín", "correcta": false},
                {"id": 4, "texto": "Madrid", "correcta": false}
            ],
            "tiempo": 30
        },
        {
            "pregunta": "¿Cuánto es 2 + 2?",
            "respuestas": [
                {"id": 1, "texto": "3", "correcta": false},
                {"id": 2, "texto": "4", "correcta": true},
                {"id": 3, "texto": "5", "correcta": false},
                {"id": 4, "texto": "22", "correcta": false}
            ],
            "tiempo": 20
        },
        {
            "pregunta": "¿En qué año llegó el hombre a la Luna?",
            "respuestas": [
                {"id": 1, "texto": "1965", "correcta": false},
                {"id": 2, "texto": "1969", "correcta": true},
                {"id": 3, "texto": "1972", "correcta": false},
                {"id": 4, "texto": "1975", "correcta": false}
            ],
            "tiempo": 30
        }
    ],
    "fecha_creacion": "2025-11-06 12:00:00",
    "total_preguntas": 3
}
```

## 📋 Checklist de Verificación

- [ ] XAMPP está corriendo
- [ ] Puedo acceder a http://localhost/AplicacionesWeb/Kahoot/
- [ ] La carpeta `data/` tiene permisos de escritura (777)
- [ ] Puedo ver la página principal con los dos botones
- [ ] Puedo crear un kahoot y me genera un código
- [ ] Puedo unirme con el código
- [ ] El juego funciona correctamente

## 🔧 Comandos Útiles

### Ver permisos de la carpeta data
```bash
ls -la /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/
```

### Dar permisos a la carpeta data
```bash
chmod 777 /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/
```

### Ver kahoots creados
```bash
ls /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/
```

### Limpiar todos los kahoots
```bash
rm /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/*.json
```

### Ver logs de errores de PHP
```bash
tail -f /opt/lampp/logs/php_error_log
```

### Ver logs de errores de Apache
```bash
tail -f /opt/lampp/logs/error_log
```

## 🎨 Personalización Rápida

### Cambiar colores principales
Edita `css/styles.css` líneas 10-11:
```css
background: linear-gradient(135deg, #TU_COLOR_1 0%, #TU_COLOR_2 100%);
```

### Cambiar tiempo por defecto
Edita `crear-kahoot.html` línea 58:
```html
<option value="30" selected>30 segundos</option>
```

### Cambiar puntos base
Edita `php/verificar-respuesta.php` línea 50:
```php
$puntos = 1000 + $bonusVelocidad; // Cambiar 1000 por el valor que quieras
```

## 📱 Probar en Múltiples Dispositivos

1. Encuentra tu IP local:
```bash
hostname -I
```

2. En otros dispositivos de la misma red, accede a:
```
http://TU_IP/AplicacionesWeb/Kahoot/
```

Ejemplo: `http://192.168.1.100/AplicacionesWeb/Kahoot/`

## ❓ FAQ - Preguntas Frecuentes

**P: ¿Puedo crear kahoots sin límite?**  
R: Sí, el sistema genera códigos únicos automáticamente.

**P: ¿Los kahoots se guardan permanentemente?**  
R: Sí, se guardan en archivos JSON en la carpeta `data/`.

**P: ¿Pueden jugar varias personas al mismo tiempo?**  
R: Sí, cada jugador juega de forma independiente con su propio nombre.

**P: ¿Se puede editar un kahoot ya creado?**  
R: Actualmente no, pero podrías editar manualmente el archivo JSON.

**P: ¿Funciona sin internet?**  
R: Sí, todo funciona localmente con XAMPP.

## 🎉 ¡Listo!

Ahora tienes todo listo para usar tu sistema Kahoot. ¡Diviértete creando y jugando!

Para más información, revisa el **README.md** completo.
