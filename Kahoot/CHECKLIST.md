# ✅ CHECKLIST - Lista de Verificación

## 📋 Antes de Iniciar

- [ ] XAMPP está instalado en `/opt/lampp/`
- [ ] Tengo acceso a la terminal
- [ ] Sé cómo abrir un navegador web

---

## 🚀 Pasos de Instalación

### 1. Verificar el Proyecto
- [ ] La carpeta `Kahoot` existe en `/opt/lampp/htdocs/AplicacionesWeb/`
- [ ] Puedo ver todos los archivos HTML
- [ ] Puedo ver las carpetas: css, js, php, includes, data

### 2. Configurar Permisos
```bash
chmod 777 /opt/lampp/htdocs/AplicacionesWeb/Kahoot/data/
```
- [ ] Ejecuté el comando anterior
- [ ] No hubo errores

### 3. Iniciar XAMPP
```bash
sudo /opt/lampp/lampp start
```
- [ ] XAMPP se inició correctamente
- [ ] Apache está corriendo
- [ ] No hay errores en la terminal

### 4. Verificar Sistema
```bash
/opt/lampp/htdocs/AplicacionesWeb/Kahoot/verificar.sh
```
- [ ] Ejecuté el script de verificación
- [ ] Todos los checks están en verde ✓
- [ ] No hay checks en rojo ✗

---

## 🌐 Probar el Sistema

### 5. Abrir en Navegador
- [ ] Abrí el navegador (Chrome, Firefox, etc.)
- [ ] Navegué a: `http://localhost/AplicacionesWeb/Kahoot/`
- [ ] Veo la página principal con dos opciones

### 6. Probar con Código de Ejemplo
- [ ] Hice clic en "Unirse con Código"
- [ ] Ingresé el código: `123456`
- [ ] El código fue aceptado
- [ ] Escribí mi nombre
- [ ] Pude comenzar el juego

### 7. Completar un Juego
- [ ] Vi las preguntas
- [ ] El temporizador funciona
- [ ] Pude seleccionar respuestas
- [ ] Vi si la respuesta fue correcta/incorrecta
- [ ] Vi mi puntuación
- [ ] Llegué a la pantalla final con estadísticas

### 8. Crear un Kahoot
- [ ] Volví al inicio
- [ ] Hice clic en "Crear Kahoot"
- [ ] Escribí un título
- [ ] Agregué al menos 2 preguntas
- [ ] Cada pregunta tiene al menos 2 respuestas
- [ ] Marqué respuestas correctas
- [ ] Hice clic en "Crear Kahoot"
- [ ] Me dieron un código de 6 dígitos
- [ ] Guardé el código

### 9. Probar Mi Kahoot
- [ ] Volví a "Unirse con Código"
- [ ] Ingresé mi código
- [ ] Funcionó correctamente
- [ ] Pude jugar mi propio kahoot

---

## 🔍 Verificar Funcionalidades

### Frontend (HTML/CSS/JS)
- [ ] La página se ve bien (colores, diseño)
- [ ] Los botones funcionan cuando hago clic
- [ ] Los modales se abren y cierran
- [ ] Las animaciones funcionan
- [ ] Es responsive (se adapta al tamaño de ventana)

### Backend (PHP)
- [ ] Puedo crear kahoots (se guarda en data/)
- [ ] Puedo validar códigos
- [ ] Las preguntas se cargan correctamente
- [ ] Las respuestas se verifican correctamente
- [ ] Los puntos se calculan bien

### AJAX
- [ ] No necesito recargar la página
- [ ] Las peticiones son rápidas
- [ ] Los errores se muestran claramente
- [ ] No veo errores en la consola (F12)

---

## 📚 Entender el Proyecto

### Documentación
- [ ] Leí `INICIO-RAPIDO.md`
- [ ] Leí `README.md` (al menos los puntos principales)
- [ ] Revisé `RESUMEN.md`
- [ ] Abrí `ayuda.html` en el navegador
- [ ] Consulté `MAPA.md` para navegar el proyecto

### Código
- [ ] Abrí el proyecto en un editor (VS Code, etc.)
- [ ] Revisé la estructura de carpetas
- [ ] Leí los comentarios en el código
- [ ] Entiendo cómo funciona cada archivo

---

## 🎯 Comprender Conceptos

### HTML
- [ ] Entiendo la estructura básica
- [ ] Sé para qué sirve cada página HTML
- [ ] Conozco los elementos principales usados

### CSS
- [ ] Entiendo el sistema de colores
- [ ] Sé cómo funciona Grid y Flexbox
- [ ] Comprendo las animaciones
- [ ] Puedo modificar estilos básicos

### JavaScript
- [ ] Entiendo async/await
- [ ] Sé cómo funciona Fetch API
- [ ] Comprendo el manejo de eventos
- [ ] Entiendo sessionStorage

### PHP
- [ ] Sé cómo se reciben datos (POST/GET)
- [ ] Entiendo cómo se guarda en JSON
- [ ] Comprendo las validaciones
- [ ] Sé cómo se responde con JSON

### AJAX
- [ ] Entiendo cliente-servidor
- [ ] Sé cómo hacer peticiones asíncronas
- [ ] Comprendo el flujo de datos
- [ ] Puedo ver las peticiones en Network (F12)

---

## 🐛 Solución de Problemas

### Si algo no funciona:
- [ ] Revisé que XAMPP esté corriendo
- [ ] Verifiqué permisos de la carpeta data/
- [ ] Abrí la consola del navegador (F12)
- [ ] Revisé la pestaña Network
- [ ] Busqué errores en la consola
- [ ] Leí el mensaje de error completo

### Si veo un error:
- [ ] Copié el mensaje de error
- [ ] Busqué en qué archivo está el problema
- [ ] Revisé el código alrededor de la línea del error
- [ ] Verifiqué que los archivos existan
- [ ] Comprobé las rutas de los archivos

---

## 📝 Para la Presentación

### Preparación
- [ ] El sistema funciona al 100%
- [ ] Puedo crear un kahoot sin errores
- [ ] Puedo jugar sin problemas
- [ ] Entiendo cómo funciona cada parte
- [ ] Puedo explicar el código
- [ ] Tengo ejemplos preparados

### Demostración
- [ ] Puedo mostrar la creación de un kahoot
- [ ] Puedo mostrar cómo jugar
- [ ] Puedo explicar el sistema de puntos
- [ ] Puedo mostrar el código fuente
- [ ] Puedo responder preguntas técnicas

### Conocimientos
- [ ] Sé explicar HTML
- [ ] Sé explicar CSS
- [ ] Sé explicar JavaScript
- [ ] Sé explicar PHP
- [ ] Sé explicar AJAX
- [ ] Entiendo la arquitectura cliente-servidor

---

## 🎓 Para el Profesor

### Documentación
- [ ] El README está completo
- [ ] Hay comentarios en el código
- [ ] La estructura es clara
- [ ] Todo está organizado

### Funcionalidad
- [ ] Todas las características funcionan
- [ ] No hay bugs críticos
- [ ] El diseño es profesional
- [ ] La experiencia de usuario es buena

### Tecnologías
- [ ] Usa HTML5
- [ ] Usa CSS3
- [ ] Usa JavaScript moderno
- [ ] Usa PHP
- [ ] Usa AJAX (Fetch API)
- [ ] Almacena en JSON

---

## ✨ Extras (Opcional)

### Personalización
- [ ] Cambié los colores del tema
- [ ] Modifiqué el sistema de puntos
- [ ] Agregué nuevas características
- [ ] Mejoré el diseño

### Optimización
- [ ] El código está limpio
- [ ] No hay código duplicado
- [ ] Las variables tienen nombres descriptivos
- [ ] Hay comentarios útiles

---

## 🏆 Estado Final

```
Total de checks completados: _____ / _____

Estado del proyecto:
[ ] 🔴 No funciona
[ ] 🟡 Funciona parcialmente
[ ] 🟢 Funciona completamente
[ ] 💚 Funciona y lo entiendo perfectamente
```

---

## 📞 Si Necesito Ayuda

1. **Primero:** Lee `INICIO-RAPIDO.md`
2. **Segundo:** Consulta `ayuda.html` en el navegador
3. **Tercero:** Revisa `README.md` completo
4. **Cuarto:** Ejecuta `verificar.sh`
5. **Quinto:** Revisa la consola del navegador (F12)

---

## 🎉 ¡Éxito!

Si completaste todos los checks, ¡felicidades! 🎊

Tu sistema Kahoot está listo para:
- ✅ Demostración
- ✅ Presentación
- ✅ Uso en clase
- ✅ Evaluación del profesor

**¡Excelente trabajo! 🚀**

---

*Última actualización: Noviembre 2025*
