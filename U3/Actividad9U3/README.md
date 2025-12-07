# 📁 Visualizador de Archivos Web

Aplicación web moderna que permite visualizar archivos PDF, Word (.docx) y Excel (.xlsx, .xls) directamente en el navegador sin necesidad de descargarlos.

## ✨ Características

- **Visualización de PDF**: Navegación por páginas, zoom in/out
- **Visualización de Word**: Convierte documentos .docx a HTML preservando formato
- **Visualización de Excel**: Muestra hojas de cálculo con pestañas para múltiples hojas
- **Drag & Drop**: Arrastra archivos directamente a la zona de carga
- **Descarga**: Descarga los archivos visualizados
- **Impresión**: Imprime directamente desde el visualizador
- **Diseño Responsivo**: Funciona en desktop, tablet y móvil

## 🚀 Tecnologías Utilizadas

- **Frontend**:
  - HTML5
  - CSS3 (con gradientes y animaciones)
  - JavaScript (ES6+)
  
- **Librerías**:
  - [PDF.js](https://mozilla.github.io/pdf.js/) - Visualización de PDF
  - [Mammoth.js](https://github.com/mwilliamson/mammoth.js) - Conversión de Word a HTML
  - [SheetJS (XLSX)](https://sheetjs.com/) - Lectura de archivos Excel

- **Backend**:
  - PHP 7.4+ (opcional, para carga al servidor)

## 📋 Requisitos

- Navegador web moderno (Chrome, Firefox, Safari, Edge)
- Servidor web con PHP (Apache, Nginx) - Solo si quieres usar la carga al servidor
- XAMPP, WAMP, LAMP o cualquier stack PHP

## 🔧 Instalación

### Opción 1: Uso Local (Sin servidor)

1. Descarga los archivos del proyecto
2. Abre `index.html` directamente en tu navegador
3. ¡Listo! Ya puedes visualizar archivos

**Nota**: En modo local, los archivos se procesan completamente en el navegador.

### Opción 2: Con Servidor PHP (Recomendado)

1. Clona o descarga el proyecto:
```bash
git clone <tu-repositorio>
cd Actividad9U3
```

2. Coloca los archivos en tu directorio web:
```bash
# Para XAMPP en Linux
cp -r * /opt/lampp/htdocs/visualizador/

# Para XAMPP en Windows
# Copia los archivos a C:\xampp\htdocs\visualizador\
```

3. Asegúrate de que la carpeta `uploads` tenga permisos de escritura:
```bash
chmod 777 uploads/
```

4. Inicia tu servidor web:
```bash
# XAMPP
sudo /opt/lampp/lampp start

# O inicia Apache y MySQL desde el panel de control de XAMPP
```

5. Accede desde tu navegador:
```
http://localhost/visualizador/
```

## 📖 Uso

1. **Cargar archivo**: 
   - Haz clic en "Seleccionar Archivo" o arrastra un archivo a la zona de carga
   - Formatos soportados: `.pdf`, `.docx`, `.doc`, `.xlsx`, `.xls`

2. **Visualizar**:
   - **PDF**: Usa los botones de navegación para cambiar de página y los controles de zoom
   - **Word**: El documento se muestra con su formato convertido a HTML
   - **Excel**: Cambia entre hojas usando las pestañas superiores

3. **Acciones**:
   - 🔄 **Cargar Otro**: Regresa a la pantalla de carga
   - 💾 **Descargar**: Descarga el archivo original
   - 🖨️ **Imprimir**: Abre el diálogo de impresión

## 📁 Estructura del Proyecto

```
Actividad9U3/
│
├── index.html          # Página principal
├── styles.css          # Estilos de la aplicación
├── script.js           # Lógica de visualización
├── upload.php          # Backend para carga de archivos (opcional)
├── uploads/            # Directorio para archivos subidos
│   └── .gitkeep
└── README.md           # Este archivo
```

## 🔒 Seguridad

El proyecto incluye validaciones de seguridad básicas:

- **Validación de tipos de archivo**: Solo se permiten extensiones específicas
- **Límite de tamaño**: Archivos hasta 10 MB (configurable en `upload.php`)
- **Nombres únicos**: Los archivos se renombran para evitar conflictos
- **Sanitización**: Validación de extensiones antes de procesar

### Mejoras de Seguridad Recomendadas (Producción)

```php
// En upload.php, añade:
- Validación MIME type
- Escaneo antivirus
- Límite de tasa de carga
- Autenticación de usuarios
- HTTPS obligatorio
```

## ⚙️ Configuración

### Modificar tamaño máximo de archivo

Edita `upload.php`:
```php
$maxFileSize = 20 * 1024 * 1024; // 20 MB
```

También ajusta la configuración de PHP en `php.ini`:
```ini
upload_max_filesize = 20M
post_max_size = 20M
```

### Cambiar zoom predeterminado del PDF

Edita `script.js`:
```javascript
let scale = 2.0; // Aumenta el zoom inicial (default: 1.5)
```

## 🎨 Personalización

### Cambiar colores del tema

Edita `styles.css`:
```css
/* Gradiente principal */
background: linear-gradient(135deg, #tu-color1 0%, #tu-color2 100%);

/* Color de botones */
.btn {
    background: #tu-color;
}
```

## 🐛 Solución de Problemas

### Los archivos Word no se visualizan correctamente
- **Causa**: Mammoth.js tiene limitaciones con formatos complejos
- **Solución**: Convierte el archivo a .docx moderno antes de subirlo

### Los archivos Excel muestran datos incorrectos
- **Causa**: Fórmulas o formatos especiales no soportados
- **Solución**: SheetJS muestra valores calculados, no fórmulas

### Error "File too large"
- **Solución**: Aumenta el límite en `upload.php` y en `php.ini`

### PDF no se carga
- **Causa**: Problema con PDF.js worker
- **Solución**: Verifica que la CDN esté accesible o descarga PDF.js localmente

## 📱 Compatibilidad

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ⚠️ Internet Explorer: No soportado

## 🤝 Contribuir

Las contribuciones son bienvenidas. Por favor:

1. Haz fork del proyecto
2. Crea una rama para tu característica (`git checkout -b feature/NuevaCaracteristica`)
3. Commit tus cambios (`git commit -m 'Añade nueva característica'`)
4. Push a la rama (`git push origin feature/NuevaCaracteristica`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la [Licencia MIT](LICENSE).

## 👨‍💻 Autor

Desarrollado con ❤️ para el curso de Aplicaciones Web

## 🔮 Futuras Mejoras

- [ ] Soporte para PowerPoint (.pptx)
- [ ] Visualización de imágenes
- [ ] Anotaciones en PDF
- [ ] Edición básica de documentos
- [ ] Compartir archivos por enlace
- [ ] Almacenamiento en la nube
- [ ] Modo oscuro
- [ ] Historial de archivos visualizados

## 📞 Soporte

Si tienes problemas o preguntas, por favor abre un issue en el repositorio.

---

**¡Disfruta visualizando tus archivos!** 🎉
