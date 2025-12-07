// Variables globales
let partidaPIN = null;
let jugadorID = null;
let jugadorNombre = null;
let preguntaActual = 0;
let puntosActuales = 0;
let timerInterval = null;
let tiempoRestante = 0;
let pollingInterval = null;
let yaRespondio = false;

// Al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    // Verificar que tengamos datos de sesión
    partidaPIN = sessionStorage.getItem('partida_pin');
    jugadorID = sessionStorage.getItem('jugador_id');
    jugadorNombre = sessionStorage.getItem('jugador_nombre');

    if (!partidaPIN || !jugadorID || !jugadorNombre) {
        alert('Sesión inválida');
        window.location.href = 'index.html';
        return;
    }

    // Mostrar nombre del jugador
    document.getElementById('player-name-display').textContent = jugadorNombre;

    // Setup event listeners
    setupAnswerButtons();

    // Iniciar polling
    iniciarPolling();
});

function setupAnswerButtons() {
    const answerButtons = document.querySelectorAll('.answer-btn');
    answerButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (!yaRespondio) {
                seleccionarRespuesta(btn);
            }
        });
    });
}

// Polling para sincronizar con el host
function iniciarPolling() {
    pollingInterval = setInterval(verificarEstado, 1000);
    verificarEstado();
}

async function verificarEstado() {
    try {
        const response = await fetch(`php/estado-partida.php?pin=${partidaPIN}`);
        const data = await response.json();

        if (data.exito) {
            const partida = data.partida;

            // Si el juego terminó
            if (partida.estado === 'finalizada') {
                clearInterval(pollingInterval);
                clearInterval(timerInterval);
                mostrarResultadosFinales();
                return;
            }

            // Si cambió la pregunta actual
            if (partida.pregunta_actual !== preguntaActual) {
                preguntaActual = partida.pregunta_actual;
                yaRespondio = false;
                cargarPregunta();
            }

            // Actualizar puntos del jugador
            const misDatos = partida.jugadores.find(j => j.id === jugadorID);
            if (misDatos) {
                puntosActuales = misDatos.puntos;
                document.getElementById('current-points').textContent = puntosActuales;
            }
        }
    } catch (error) {
        console.error('Error al verificar estado:', error);
    }
}

async function cargarPregunta() {
    try {
        const response = await fetch(
            `php/obtener-pregunta-jugador.php?pin=${partidaPIN}&pregunta=${preguntaActual}`
        );
        const data = await response.json();

        if (!data.exito) {
            console.error('Error al cargar pregunta');
            return;
        }

        mostrarPregunta(data.pregunta);
    } catch (error) {
        console.error('Error:', error);
    }
}

function mostrarPregunta(pregunta) {
    // Ocultar pantallas
    document.getElementById('result-screen').style.display = 'none';
    document.getElementById('game-screen').style.display = 'block';

    // Actualizar contador
    document.getElementById('question-counter').textContent = 
        `Pregunta ${preguntaActual + 1}`;

    // Mostrar pregunta
    document.getElementById('question-text').textContent = pregunta.pregunta;

    // Mostrar respuestas
    pregunta.respuestas.forEach((respuesta, index) => {
        document.getElementById(`answer-${index + 1}`).textContent = respuesta.texto;
    });

    // Habilitar botones
    const answerButtons = document.querySelectorAll('.answer-btn');
    answerButtons.forEach(btn => {
        btn.disabled = false;
        btn.classList.remove('selected', 'correct', 'incorrect', 'disabled');
    });

    // Iniciar timer
    tiempoRestante = pregunta.tiempo;
    iniciarTimer();
}

function iniciarTimer() {
    const timerBar = document.getElementById('timer-bar');
    const timerCircle = document.getElementById('timer-circle');
    const tiempoTotal = tiempoRestante;

    timerCircle.textContent = tiempoRestante;
    timerBar.style.width = '100%';

    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        tiempoRestante--;
        timerCircle.textContent = tiempoRestante;

        const porcentaje = (tiempoRestante / tiempoTotal) * 100;
        timerBar.style.width = porcentaje + '%';

        if (tiempoRestante <= 0) {
            clearInterval(timerInterval);
            if (!yaRespondio) {
                // Tiempo agotado sin responder
                deshabilitarRespuestas();
            }
        }
    }, 1000);
}

async function seleccionarRespuesta(button) {
    if (yaRespondio) return;

    yaRespondio = true;
    clearInterval(timerInterval);

    const respuestaId = parseInt(button.dataset.respuestaId);

    // Deshabilitar todos los botones
    const answerButtons = document.querySelectorAll('.answer-btn');
    answerButtons.forEach(btn => {
        btn.disabled = true;
        btn.classList.add('disabled');
    });

    // Marcar respuesta seleccionada
    button.classList.add('selected');

    try {
        // Enviar respuesta al servidor
        const response = await fetch('php/responder-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                pin: partidaPIN,
                jugador_id: jugadorID,
                respuesta_id: respuestaId,
                tiempo_restante: tiempoRestante
            })
        });

        const data = await response.json();

        if (data.exito) {
            mostrarResultado(data.correcta, data.puntos);
        }
    } catch (error) {
        console.error('Error al enviar respuesta:', error);
    }
}

function deshabilitarRespuestas() {
    const answerButtons = document.querySelectorAll('.answer-btn');
    answerButtons.forEach(btn => {
        btn.disabled = true;
        btn.classList.add('disabled');
    });

    mostrarResultado(false, 0);
}

async function mostrarResultado(correcta, puntos) {
    // Actualizar puntos
    puntosActuales += puntos;
    document.getElementById('current-points').textContent = puntosActuales;

    // Ocultar juego, mostrar resultado
    document.getElementById('game-screen').style.display = 'none';
    document.getElementById('result-screen').style.display = 'flex';

    const resultIcon = document.getElementById('result-icon');
    const resultTitle = document.getElementById('result-title');
    const pointsEarned = document.getElementById('points-earned');

    if (correcta) {
        resultIcon.textContent = '✓';
        resultIcon.className = 'result-icon correct';
        resultTitle.textContent = '¡Correcto!';
        resultTitle.className = 'result-title correct';
        pointsEarned.textContent = `+${puntos} puntos`;
    } else {
        resultIcon.textContent = '✗';
        resultIcon.className = 'result-icon incorrect';
        resultTitle.textContent = 'Incorrecto';
        resultTitle.className = 'result-title incorrect';
        pointsEarned.textContent = '+0 puntos';
    }

    // Obtener posición en el leaderboard
    await obtenerPosicion();
}

async function obtenerPosicion() {
    try {
        const response = await fetch(`php/obtener-leaderboard.php?pin=${partidaPIN}`);
        const data = await response.json();

        if (data.exito) {
            const jugadores = data.jugadores;
            const miPosicion = jugadores.findIndex(j => j.id === jugadorID) + 1;

            document.getElementById('position-num').textContent = miPosicion;
            document.getElementById('total-players').textContent = jugadores.length;
            document.getElementById('total-points-display').textContent = 
                `${puntosActuales} puntos totales`;
        }
    } catch (error) {
        console.error('Error al obtener posición:', error);
    }
}

async function mostrarResultadosFinales() {
    document.getElementById('game-screen').style.display = 'none';
    document.getElementById('result-screen').style.display = 'none';
    document.getElementById('final-screen').style.display = 'flex';

    try {
        const response = await fetch(`php/obtener-leaderboard.php?pin=${partidaPIN}`);
        const data = await response.json();

        if (data.exito) {
            const jugadores = data.jugadores;
            const miPosicion = jugadores.findIndex(j => j.id === jugadorID) + 1;

            // Mostrar medalla según posición
            const medals = ['🥇', '🥈', '🥉', '🏅', '🏅'];
            const positionTexts = ['1er Lugar', '2do Lugar', '3er Lugar', `${miPosicion}° Lugar`, `${miPosicion}° Lugar`];
            
            const medalIndex = Math.min(miPosicion - 1, 4);
            document.getElementById('final-medal').textContent = medals[medalIndex];
            document.getElementById('final-position-text').textContent = 
                miPosicion <= 3 ? positionTexts[miPosicion - 1] : `${miPosicion}° Lugar`;
            document.getElementById('final-points').textContent = `${puntosActuales} puntos`;

            // Mostrar leaderboard completo
            const leaderboardHtml = jugadores.map((jugador, index) => `
                <div class="leaderboard-row ${jugador.id === jugadorID ? 'me' : ''}">
                    <span class="rank">${index + 1}</span>
                    <span class="name">${jugador.nombre}${jugador.id === jugadorID ? ' (Tú)' : ''}</span>
                    <span class="points">${jugador.puntos} pts</span>
                </div>
            `).join('');

            document.getElementById('final-leaderboard-list').innerHTML = leaderboardHtml;
        }
    } catch (error) {
        console.error('Error al obtener resultados finales:', error);
    }
}
