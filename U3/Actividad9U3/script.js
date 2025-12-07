// Variables globales
let currentFile = null;
let pdfDoc = null;
let pageNum = 1;
let pageRendering = false;
let pageNumPending = null;
let scale = 1.5;
let currentWorkbook = null;
let currentZoom = 100;

// Configuración de PDF.js
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

// Elementos del DOM
const fileInput = document.getElementById('fileInput');
const uploadArea = document.getElementById('uploadArea');
const fileInfo = document.getElementById('fileInfo');
const viewerContainer = document.getElementById('viewerContainer');
const controls = document.getElementById('controls');
const pdfViewer = document.getElementById('pdfViewer');
const wordViewer = document.getElementById('wordViewer');
const excelViewer = document.getElementById('excelViewer');
const errorDisplay = document.getElementById('errorDisplay');

// Event Listeners
fileInput.addEventListener('change', handleFileSelect);
uploadArea.addEventListener('click', () => fileInput.click());
uploadArea.addEventListener('dragover', handleDragOver);
uploadArea.addEventListener('dragleave', handleDragLeave);
uploadArea.addEventListener('drop', handleDrop);

document.getElementById('downloadBtn').addEventListener('click', downloadFile);
document.getElementById('printBtn').addEventListener('click', printFile);

// Funciones de manejo de archivos
function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        processFile(file);
    }
}

function handleDragOver(e) {
    e.preventDefault();
    uploadArea.classList.add('drag-over');
}

function handleDragLeave(e) {
    e.preventDefault();
    uploadArea.classList.remove('drag-over');
}

function handleDrop(e) {
    e.preventDefault();
    uploadArea.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) {
        processFile(file);
    }
}

function processFile(file) {
    currentFile = file;
    const fileExtension = file.name.split('.').pop().toLowerCase();
    
    // Actualizar información del archivo
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = formatFileSize(file.size);
    document.getElementById('fileType').textContent = getFileTypeName(fileExtension);
    
    fileInfo.style.display = 'block';
    uploadArea.style.display = 'none';
    controls.style.display = 'flex';
    viewerContainer.style.display = 'block';
    
    // Ocultar todos los viewers
    hideAllViewers();
    
    // Procesar según el tipo de archivo
    switch (fileExtension) {
        case 'pdf':
            loadPDF(file);
            break;
        case 'docx':
        case 'doc':
            loadWord(file);
            break;
        case 'xlsx':
        case 'xls':
            loadExcel(file);
            break;
        default:
            showError('Formato de archivo no soportado');
    }
}

function hideAllViewers() {
    pdfViewer.style.display = 'none';
    wordViewer.style.display = 'none';
    excelViewer.style.display = 'none';
    errorDisplay.style.display = 'none';
}

// ========== FUNCIONES PARA PDF ==========
async function loadPDF(file) {
    try {
        const fileURL = URL.createObjectURL(file);
        const loadingTask = pdfjsLib.getDocument(fileURL);
        
        pdfDoc = await loadingTask.promise;
        document.getElementById('pageCount').textContent = pdfDoc.numPages;
        
        pdfViewer.style.display = 'block';
        document.getElementById('zoomControls').style.display = 'flex';
        
        renderPage(pageNum);
    } catch (error) {
        showError('Error al cargar el PDF: ' + error.message);
    }
}

function renderPage(num) {
    pageRendering = true;
    
    pdfDoc.getPage(num).then(function(page) {
        const canvas = document.getElementById('pdfCanvas');
        const ctx = canvas.getContext('2d');
        const viewport = page.getViewport({ scale: scale });
        
        canvas.height = viewport.height;
        canvas.width = viewport.width;
        
        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        
        const renderTask = page.render(renderContext);
        
        renderTask.promise.then(function() {
            pageRendering = false;
            if (pageNumPending !== null) {
                renderPage(pageNumPending);
                pageNumPending = null;
            }
        });
    });
    
    document.getElementById('pageNum').textContent = num;
}

function queueRenderPage(num) {
    if (pageRendering) {
        pageNumPending = num;
    } else {
        renderPage(num);
    }
}

function prevPage() {
    if (pageNum <= 1) {
        return;
    }
    pageNum--;
    queueRenderPage(pageNum);
}

function nextPage() {
    if (pageNum >= pdfDoc.numPages) {
        return;
    }
    pageNum++;
    queueRenderPage(pageNum);
}

function zoomIn() {
    if (currentFile.name.endsWith('.pdf')) {
        scale += 0.25;
        currentZoom = Math.round((scale / 1.5) * 100);
        document.getElementById('zoomLevel').textContent = currentZoom + '%';
        renderPage(pageNum);
    }
}

function zoomOut() {
    if (currentFile.name.endsWith('.pdf') && scale > 0.5) {
        scale -= 0.25;
        currentZoom = Math.round((scale / 1.5) * 100);
        document.getElementById('zoomLevel').textContent = currentZoom + '%';
        renderPage(pageNum);
    }
}

// ========== FUNCIONES PARA WORD ==========
async function loadWord(file) {
    try {
        const arrayBuffer = await file.arrayBuffer();
        const result = await mammoth.convertToHtml({ arrayBuffer: arrayBuffer });
        
        document.getElementById('wordContent').innerHTML = result.value;
        wordViewer.style.display = 'block';
        
        if (result.messages.length > 0) {
            console.log('Advertencias al convertir:', result.messages);
        }
    } catch (error) {
        showError('Error al cargar el documento Word: ' + error.message);
    }
}

// ========== FUNCIONES PARA EXCEL ==========
async function loadExcel(file) {
    try {
        const data = await file.arrayBuffer();
        const workbook = XLSX.read(data, { type: 'array' });
        currentWorkbook = workbook;
        
        // Crear tabs para cada hoja
        const tabsContainer = document.getElementById('excelTabs');
        tabsContainer.innerHTML = '';
        
        workbook.SheetNames.forEach((sheetName, index) => {
            const tab = document.createElement('div');
            tab.className = 'excel-tab' + (index === 0 ? ' active' : '');
            tab.textContent = sheetName;
            tab.onclick = () => showExcelSheet(sheetName);
            tabsContainer.appendChild(tab);
        });
        
        excelViewer.style.display = 'block';
        showExcelSheet(workbook.SheetNames[0]);
    } catch (error) {
        showError('Error al cargar el archivo Excel: ' + error.message);
    }
}

function showExcelSheet(sheetName) {
    // Actualizar tabs activos
    document.querySelectorAll('.excel-tab').forEach(tab => {
        if (tab.textContent === sheetName) {
            tab.classList.add('active');
        } else {
            tab.classList.remove('active');
        }
    });
    
    // Renderizar hoja
    const worksheet = currentWorkbook.Sheets[sheetName];
    const htmlTable = XLSX.utils.sheet_to_html(worksheet, {
        header: '',
        footer: ''
    });
    
    document.getElementById('excelContent').innerHTML = htmlTable;
}

// ========== FUNCIONES DE UTILIDAD ==========
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function getFileTypeName(extension) {
    const types = {
        'pdf': 'Documento PDF',
        'doc': 'Documento Word',
        'docx': 'Documento Word',
        'xls': 'Hoja de cálculo Excel',
        'xlsx': 'Hoja de cálculo Excel'
    };
    return types[extension] || 'Desconocido';
}

function showError(message) {
    errorDisplay.textContent = '❌ ' + message;
    errorDisplay.style.display = 'block';
    viewerContainer.style.display = 'block';
}

function downloadFile() {
    if (currentFile) {
        const url = URL.createObjectURL(currentFile);
        const a = document.createElement('a');
        a.href = url;
        a.download = currentFile.name;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
}

function printFile() {
    if (currentFile) {
        const fileExtension = currentFile.name.split('.').pop().toLowerCase();
        
        if (fileExtension === 'pdf') {
            // Para PDF, usar la ventana del PDF
            const url = URL.createObjectURL(currentFile);
            const printWindow = window.open(url);
            printWindow.addEventListener('load', function() {
                printWindow.print();
            });
        } else if (fileExtension === 'docx' || fileExtension === 'doc') {
            // Para Word, imprimir el contenido convertido
            const content = document.getElementById('wordContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Imprimir Documento</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        img { max-width: 100%; }
                    </style>
                </head>
                <body>${content}</body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        } else if (fileExtension === 'xlsx' || fileExtension === 'xls') {
            // Para Excel, imprimir la tabla actual
            const content = document.getElementById('excelContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Imprimir Hoja de Cálculo</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        table { border-collapse: collapse; width: 100%; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #667eea; color: white; }
                    </style>
                </head>
                <body>${content}</body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
    }
}

// Inicialización
console.log('Visualizador de archivos cargado correctamente');
console.log('Formatos soportados: PDF, Word (.docx), Excel (.xlsx, .xls)');
