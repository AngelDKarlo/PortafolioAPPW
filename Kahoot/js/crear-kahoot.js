// ==========================================
// CREAR KAHOOT - JavaScript
// ==========================================

// Variables globales
let preguntas = [];
let preguntaActualEditando = null;

// Elementos del DOM
const kahootTitulo = document.getElementById('kahoot-titulo');
const kahootDescripcion = document.getElementById('kahoot-descripcion');
const questionsList = document.getElementById('questions-list');
const questionCount = document.getElementById('question-count');
const addQuestionBtn = document.getElementById('add-question-btn');
const createKahootBtn = document.getElementById('create-kahoot-btn');
const cancelBtn = document.getElementById('cancel-btn');

// Modal de pregunta
const questionModal = document.getElementById('question-modal');
const closeModal = document.querySelector('.close');
const questionText = document.getElementById('question-text');
const timeLimit = document.getElementById('time-limit');
const saveQuestionBtn = document.getElementById('save-question-btn');
const cancelQuestionBtn = document.getElementById('cancel-question-btn');

// Modal de código
const codeModal = document.getElementById('code-modal');
const kahootCodeDisplay = document.getElementById('kahoot-code');
const closeCodeBtn = document.getElementById('close-code-btn');

// ==========================================
// Event Listeners
// ==========================================

// Abrir modal para agregar pregunta
addQuestionBtn.addEventListener('click', () => {
    preguntaActualEditando = null;
    limpiarFormularioPregunta();
    questionModal.style.display = 'block';
});

// Cerrar modal
closeModal.addEventListener('click', () => {
    questionModal.style.display = 'none';
});

cancelQuestionBtn.addEventListener('click', () => {
    questionModal.style.display = 'none';
});

// Guardar pregunta
saveQuestionBtn.addEventListener('click', guardarPregunta);

// Crear Kahoot
createKahootBtn.addEventListener('click', crearKahoot);

// Cancelar
cancelBtn.addEventListener('click', () => {
    if (confirm('¿Estás seguro de que quieres cancelar? Se perderán todos los cambios.')) {
        window.location.href = 'index.html';
    }
});

// Cerrar modal cuando se hace clic fuera de él
window.addEventListener('click', (e) => {
    if (e.target === questionModal) {
        questionModal.style.display = 'none';
    }
});

// Cerrar modal de código
closeCodeBtn.addEventListener('click', () => {
    window.location.href = 'index.html';
});

// ==========================================
// Funciones
// ==========================================

function limpiarFormularioPregunta() {
    questionText.value = '';
    timeLimit.value = '30';
    
    document.querySelectorAll('.answer-input').forEach(input => {
        input.value = '';
    });
    
    document.querySelectorAll('.correct-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
}

function guardarPregunta() {
    // Validar pregunta
    const pregunta = questionText.value.trim();
    if (!pregunta) {
        alert('Por favor, escribe la pregunta');
        return;
    }
    
    // Obtener respuestas
    const respuestas = [];
    const answerInputs = document.querySelectorAll('.answer-input');
    const correctCheckboxes = document.querySelectorAll('.correct-checkbox');
    
    let respuestasValidas = 0;
    let hayCorrecta = false;
    
    answerInputs.forEach((input, index) => {
        const texto = input.value.trim();
        if (texto) {
            const correcta = correctCheckboxes[index].checked;
            respuestas.push({
                id: index + 1,
                texto: texto,
                correcta: correcta
            });
            respuestasValidas++;
            if (correcta) hayCorrecta = true;
        }
    });
    
    // Validaciones
    if (respuestasValidas < 2) {
        alert('Debe haber al menos 2 respuestas con texto');
        return;
    }
    
    if (!hayCorrecta) {
        alert('Debe haber al menos una respuesta correcta');
        return;
    }
    
    // Crear objeto de pregunta
    const nuevaPregunta = {
        pregunta: pregunta,
        respuestas: respuestas,
        tiempo: parseInt(timeLimit.value)
    };
    
    // Agregar o actualizar pregunta
    if (preguntaActualEditando !== null) {
        preguntas[preguntaActualEditando] = nuevaPregunta;
    } else {
        preguntas.push(nuevaPregunta);
    }
    
    // Actualizar UI
    actualizarListaPreguntas();
    questionModal.style.display = 'none';
}

function actualizarListaPreguntas() {
    questionCount.textContent = `(${preguntas.length})`;
    
    if (preguntas.length === 0) {
        questionsList.innerHTML = '<p style="text-align: center; color: #999;">No hay preguntas agregadas aún</p>';
        return;
    }
    
    questionsList.innerHTML = '';
    
    preguntas.forEach((pregunta, index) => {
        const questionItem = document.createElement('div');
        questionItem.className = 'question-item';
        
        const respuestasHTML = pregunta.respuestas.map(resp => {
            const clase = resp.correcta ? 'correct' : 'incorrect';
            return `<div class="answer-preview ${clase}">${resp.texto}</div>`;
        }).join('');
        
        questionItem.innerHTML = `
            <button class="delete-question" onclick="eliminarPregunta(${index})">×</button>
            <h3>Pregunta ${index + 1}: ${pregunta.pregunta}</h3>
            <p style="color: #666; margin-bottom: 10px;">Tiempo: ${pregunta.tiempo}s</p>
            <div class="question-answers">
                ${respuestasHTML}
            </div>
        `;
        
        questionsList.appendChild(questionItem);
    });
}

function eliminarPregunta(index) {
    if (confirm('¿Estás seguro de que quieres eliminar esta pregunta?')) {
        preguntas.splice(index, 1);
        actualizarListaPreguntas();
    }
}

async function crearKahoot() {
    // Validaciones
    const titulo = kahootTitulo.value.trim();
    if (!titulo) {
        alert('Por favor, escribe un título para el Kahoot');
        kahootTitulo.focus();
        return;
    }
    
    if (preguntas.length === 0) {
        alert('Debes agregar al menos una pregunta');
        return;
    }
    
    // Preparar datos
    const datos = {
        titulo: titulo,
        descripcion: kahootDescripcion.value.trim(),
        preguntas: preguntas
    };
    
    // Deshabilitar botón
    createKahootBtn.disabled = true;
    createKahootBtn.textContent = 'Creando...';
    
    try {
        // Enviar a PHP mediante AJAX
        const response = await fetch('php/crear-kahoot.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(datos)
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Mostrar código en modal
            kahootCodeDisplay.textContent = result.data.codigo;
            codeModal.style.display = 'block';
        } else {
            alert('Error: ' + result.message);
            createKahootBtn.disabled = false;
            createKahootBtn.textContent = 'Crear Kahoot';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al crear el Kahoot. Por favor, intenta de nuevo.');
        createKahootBtn.disabled = false;
        createKahootBtn.textContent = 'Crear Kahoot';
    }
}

// Hacer la función disponible globalmente
window.eliminarPregunta = eliminarPregunta;
