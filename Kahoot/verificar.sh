#!/bin/bash

# Script de Verificación del Sistema Kahoot
# Este script verifica que todo esté configurado correctamente

echo "=========================================="
echo "🔍 VERIFICACIÓN DEL SISTEMA KAHOOT"
echo "=========================================="
echo ""

# Color codes
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Contador de checks
CHECKS_OK=0
CHECKS_FAIL=0

# Función para check
check() {
    if [ $1 -eq 0 ]; then
        echo -e "${GREEN}✓${NC} $2"
        ((CHECKS_OK++))
    else
        echo -e "${RED}✗${NC} $2"
        ((CHECKS_FAIL++))
    fi
}

# 1. Verificar que XAMPP esté instalado
echo "📦 Verificando instalación..."
if [ -d "/opt/lampp" ]; then
    check 0 "XAMPP está instalado"
else
    check 1 "XAMPP NO está instalado"
fi

# 2. Verificar que el proyecto exista
if [ -d "/opt/lampp/htdocs/AplicacionesWeb/Kahoot" ]; then
    check 0 "Proyecto Kahoot existe"
else
    check 1 "Proyecto Kahoot NO existe"
    exit 1
fi

# Cambiar al directorio del proyecto
cd /opt/lampp/htdocs/AplicacionesWeb/Kahoot

echo ""
echo "📁 Verificando archivos..."

# 3. Verificar archivos HTML
for file in index.html crear-kahoot.html unirse.html juego.html ayuda.html; do
    if [ -f "$file" ]; then
        check 0 "$file existe"
    else
        check 1 "$file NO existe"
    fi
done

echo ""
echo "🎨 Verificando CSS..."

# 4. Verificar CSS
if [ -f "css/styles.css" ]; then
    check 0 "styles.css existe"
    lines=$(wc -l < css/styles.css)
    if [ $lines -gt 900 ]; then
        check 0 "styles.css tiene contenido ($lines líneas)"
    else
        check 1 "styles.css parece incompleto ($lines líneas)"
    fi
else
    check 1 "styles.css NO existe"
fi

echo ""
echo "⚡ Verificando JavaScript..."

# 5. Verificar JS
for file in crear-kahoot.js unirse.js juego.js; do
    if [ -f "js/$file" ]; then
        check 0 "js/$file existe"
    else
        check 1 "js/$file NO existe"
    fi
done

echo ""
echo "🔧 Verificando PHP..."

# 6. Verificar PHP
for file in crear-kahoot.php validar-codigo.php obtener-preguntas.php verificar-respuesta.php; do
    if [ -f "php/$file" ]; then
        check 0 "php/$file existe"
    else
        check 1 "php/$file NO existe"
    fi
done

if [ -f "includes/config.php" ]; then
    check 0 "includes/config.php existe"
else
    check 1 "includes/config.php NO existe"
fi

echo ""
echo "💾 Verificando carpeta de datos..."

# 7. Verificar carpeta data
if [ -d "data" ]; then
    check 0 "Carpeta data/ existe"
    
    # Verificar permisos
    perms=$(stat -c %a data)
    if [ "$perms" = "777" ] || [ "$perms" = "755" ]; then
        check 0 "Carpeta data/ tiene permisos correctos ($perms)"
    else
        check 1 "Carpeta data/ necesita permisos (actual: $perms, requerido: 777)"
        echo -e "  ${YELLOW}Solución: chmod 777 data/${NC}"
    fi
    
    # Contar kahoots
    kahoot_count=$(ls data/kahoot_*.json 2>/dev/null | wc -l)
    echo -e "  ℹ️  Kahoots guardados: $kahoot_count"
    
else
    check 1 "Carpeta data/ NO existe"
fi

echo ""
echo "📚 Verificando documentación..."

# 8. Verificar documentación
for file in README.md INICIO-RAPIDO.md RESUMEN.md MAPA.md; do
    if [ -f "$file" ]; then
        check 0 "$file existe"
    else
        check 1 "$file NO existe"
    fi
done

echo ""
echo "🌐 Verificando servidor..."

# 9. Verificar si Apache está corriendo
if pgrep -x "httpd" > /dev/null || pgrep -x "apache2" > /dev/null; then
    check 0 "Apache está corriendo"
    
    # Verificar si el sitio es accesible
    if curl -s -o /dev/null -w "%{http_code}" "http://localhost/AplicacionesWeb/Kahoot/" | grep -q "200"; then
        check 0 "Sitio web es accesible"
    else
        check 1 "Sitio web NO es accesible"
    fi
else
    check 1 "Apache NO está corriendo"
    echo -e "  ${YELLOW}Solución: sudo /opt/lampp/lampp start${NC}"
fi

echo ""
echo "=========================================="
echo "📊 RESUMEN"
echo "=========================================="
echo -e "${GREEN}Checks exitosos: $CHECKS_OK${NC}"
echo -e "${RED}Checks fallidos: $CHECKS_FAIL${NC}"
echo ""

# Resultado final
if [ $CHECKS_FAIL -eq 0 ]; then
    echo -e "${GREEN}✅ ¡TODO ESTÁ CORRECTO!${NC}"
    echo ""
    echo "🚀 Puedes acceder al proyecto en:"
    echo "   http://localhost/AplicacionesWeb/Kahoot/"
    echo ""
    echo "🎮 Código de prueba: 123456"
    exit 0
else
    echo -e "${RED}⚠️  HAY PROBLEMAS QUE CORREGIR${NC}"
    echo ""
    echo "Por favor, revisa los errores marcados arriba."
    exit 1
fi
