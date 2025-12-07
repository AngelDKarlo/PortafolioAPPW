// ==========================================
// JUEGO KAHOOT - JavaScript
// ==========================================

// Variables del juego
let codigo = '';
let nombreJugador = '';
let preguntas = [];
let preguntaActual = 0;
let puntuacionTotal = 0;
let respuestasCorrectas = 0;
let tiempoRestante = 30;
let temporizador = null;
let respuestaSeleccionada = false;

// Elementos del DOM
const displayCode = document.getElementById('display-code');
const displayPlayer = document.getElementById('display-player');
const currentScore = document.getElementById('current-score');
const currentQuestionNum = document.getElementById('current-question-num');
const totalQuestions = document.getElementById('total-questions');
const questionText = document.getElementById('question-text');
const timeRemaining = document.getElementById('time-remaining');
const timerBar = document.getElementById('timer-bar');
const answerButtons = document.querySelectorAll('.answer-btn');
const resultScreen = document.getElementById('result-screen');
const resultIcon = document.getElementById('result-icon');
const resultTitle = document.getElementById('result-title');
const resultMessage = document.getElementById('result-message');
const pointsEarned = document.getElementById('points-earned');
const resultScore = document.getElementById('result-score');
const finalScreen = document.getElementById('final-screen');
const finalScore = document.getElementById('final-score');
const correctAnswers = document.getElementById('correct-answers');
const accuracy = document.getElementById('accuracy');

// ==========================================
// Inicialización
// ==========================================

window.addEventListener('DOMContentLoaded', async () => {
    // Verificar que tenemos los datos necesarios
    codigo = sessionStorage.getItem('kahoot_codigo');
    nombreJugador = sessionStorage.getItem('jugador_nombre');
    
    if (!codigo || !nombreJugador) {
        alert('No hay información de juego. Redirigiendo al inicio...');
        window.location.href = 'index.html';
        return;
    }
    
    // Mostrar información del jugador
    displayCode.textContent = codigo;
    displayPlayer.textContent = nombreJugador;
    
    // Cargar preguntas
    await cargarPreguntas();
});

// ==========================================
// Funciones Principales
// ==========================================

async function cargarPreguntas() {
    try {
        const response = await fetch(`php/obtener-preguntas.php?codigo=${codigo}`);
        const result = await response.json();
        
        if (result.success) {
            preguntas = result.data.preguntas;
            totalQuestions.textContent = preguntas.length;
            
            // Iniciar el juego
            mostrarPregunta();
        } else {
            alert('Error: ' + result.message);
            window.location.href = 'index.html';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar las preguntas');
        window.location.href = 'index.html';
    }
}

function mostrarPregunta() {
    if (preguntaActual >= preguntas.length) {
        // Juego terminado
        mostrarPantallaFinal();
        return;
    }
    
    // Resetear estado
    respuestaSeleccionada = false;
    resultScreen.style.display = 'none';
    
    const pregunta = preguntas[preguntaActual];
    
    // Actualizar contador de pregunta
    currentQuestionNum.textContent = preguntaActual + 1;
    
    // Mostrar pregunta
    questionText.textContent = pregunta.pregunta;
    
    // Configurar tiempo
    tiempoRestante = pregunta.tiempo;
    timeRemaining.textContent = tiempoRestante;
    
    // Mostrar respuestas
    answerButtons.forEach((btn, index) => {
        const respuesta = pregunta.respuestas[index];
        if (respuesta) {
            btn.style.display = 'flex';
            btn.querySelector('.answer-text').textContent = respuesta.texto;
            btn.disabled = false;
            btn.classList.remove('correct', 'incorrect');
        } else {
            btn.style.display = 'none';
        }
    });
    
    // Iniciar temporizador
    iniciarTemporizador();
    
    // Event listeners para respuestas
    answerButtons.forEach(btn => {
        btn.onclick = () => seleccionarRespuesta(btn);
    });
}

function iniciarTemporizador() {
    // Resetear barra
    timerBar.style.width = '100%';
    
    // Limpiar temporizador anterior si existe
    if (temporizador) {
        clearInterval(temporizador);
    }
    
    temporizador = setInterval(() => {
        tiempoRestante--;
        timeRemaining.textContent = tiempoRestante;
        
        // Actualizar barra de progreso
        const pregunta = preguntas[preguntaActual];
        const porcentaje = (tiempoRestante / pregunta.tiempo) * 100;
        timerBar.style.width = porcentaje + '%';
        
        // Cambiar color de la barra según el tiempo
        if (porcentaje < 30) {
            timerBar.style.background = 'linear-gradient(90deg, #e74c3c, #c0392b)';
        } else if (porcentaje < 60) {
            timerBar.style.background = 'linear-gradient(90deg, #f39c12, #e67e22)';
        }
        
        if (tiempoRestante <= 0) {
            clearInterval(temporizador);
            if (!respuestaSeleccionada) {
                // Tiempo agotado sin respuesta
                tiempoAgotado();
            }
        }
    }, 1000);
}

async function seleccionarRespuesta(boton) {
    if (respuestaSeleccionada) return;
    
    respuestaSeleccionada = true;
    clearInterval(temporizador);
    
    // Deshabilitar todos los botones
    answerButtons.forEach(btn => btn.disabled = true);
    
    const respuestaId = parseInt(boton.dataset.answer);
    
    try {
        // Verificar respuesta con el servidor
        const response = await fetch('php/verificar-respuesta.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                codigo: codigo,
                pregunta_id: preguntaActual + 1,
                respuesta_id: respuestaId,
                tiempo_restante: tiempoRestante
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            mostrarResultado(result.data);
        } else {
            alert('Error al verificar respuesta: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al verificar la respuesta');
    }
}

function tiempoAgotado() {
    respuestaSeleccionada = true;
    answerButtons.forEach(btn => btn.disabled = true);
    
    // Mostrar como incorrecta
    mostrarResultado({
        correcta: false,
        puntos: 0,
        respuesta_correcta: null
    });
}

function mostrarResultado(datos) {
    // Actualizar puntuación si es correcta
    if (datos.correcta) {
        puntuacionTotal += datos.puntos;
        respuestasCorrectas++;
        currentScore.textContent = puntuacionTotal;
        
        // Marcar botón como correcto
        answerButtons.forEach(btn => {
            if (parseInt(btn.dataset.answer) === datos.respuesta_correcta) {
                btn.classList.add('correct');
            }
        });
        
        // Configurar pantalla de resultado
        resultIcon.classList.remove('incorrect');
        resultIcon.classList.add('correct');
        resultIcon.innerHTML = `
            <svg width="100" height="100" viewBox="0 0 24 24">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" fill="currentColor"/>
            </svg>
        `;
        resultTitle.textContent = '¡Correcto!';
        resultMessage.innerHTML = `Has ganado <strong>${datos.puntos}</strong> puntos`;
    } else {
        // Marcar botón como incorrecto
        answerButtons.forEach(btn => {
            if (!btn.disabled && btn.style.display !== 'none') {
                if (parseInt(btn.dataset.answer) === datos.respuesta_correcta) {
                    btn.classList.add('correct');
                } else {
                    btn.classList.add('incorrect');
                }
            }
        });
        
        // Configurar pantalla de resultado
        resultIcon.classList.remove('correct');
        resultIcon.classList.add('incorrect');
        resultIcon.innerHTML = `
            <svg width="100" height="100" viewBox="0 0 24 24">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" fill="currentColor"/>
            </svg>
        `;
        resultTitle.textContent = '¡Incorrecto!';
        resultMessage.innerHTML = `Has ganado <strong>0</strong> puntos`;
    }
    
    resultScore.textContent = puntuacionTotal;
    
    // Mostrar pantalla de resultado
    resultScreen.style.display = 'flex';
    
    // Continuar a la siguiente pregunta después de 3 segundos
    setTimeout(() => {
        preguntaActual++;
        mostrarPregunta();
    }, 3000);
}

function mostrarPantallaFinal() {
    // Calcular precisión
    const precisionPorcentaje = Math.round((respuestasCorrectas / preguntas.length) * 100);
    
    // Actualizar valores
    finalScore.textContent = puntuacionTotal;
    correctAnswers.textContent = `${respuestasCorrectas}/${preguntas.length}`;
    accuracy.textContent = precisionPorcentaje + '%';
    
    // Mostrar pantalla final
    finalScreen.style.display = 'flex';
    
    // Limpiar sessionStorage
    sessionStorage.removeItem('kahoot_codigo');
    sessionStorage.removeItem('kahoot_titulo');
    sessionStorage.removeItem('jugador_nombre');
}
