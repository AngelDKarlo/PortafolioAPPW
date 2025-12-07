// Variables globales
let partidaPIN = null;
let kahootSeleccionado = null;
let pollingInterval = null;
let preguntaActual = 0;
let timerInterval = null;
let tiempoRestante = 0;

// Al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    cargarKahoots();
    setupEventListeners();
});

function setupEventListeners() {
    document.getElementById('use-manual-code-btn').addEventListener('click', usarCodigoManual);
    document.getElementById('cancel-game-btn').addEventListener('click', cancelarPartida);
    document.getElementById('start-game-btn').addEventListener('click', iniciarJuego);
    document.getElementById('next-question-btn').addEventListener('click', siguientePregunta);
    
    document.getElementById('manual-code').addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
}

// Cargar kahoots disponibles
async function cargarKahoots() {
    try {
        const response = await fetch('php/listar-kahoots.php');
        const data = await response.json();
        
        if (data.exito) {
            mostrarKahoots(data.kahoots);
        } else {
            document.getElementById('kahoots-list').innerHTML = '<p class="error">No se encontraron kahoots</p>';
        }
    } catch (error) {
        console.error('Error al cargar kahoots:', error);
        document.getElementById('kahoots-list').innerHTML = '<p class="error">Error al cargar kahoots</p>';
    }
}

function mostrarKahoots(kahoots) {
    const container = document.getElementById('kahoots-list');
    
    if (kahoots.length === 0) {
        container.innerHTML = '<p class="no-kahoots">No hay kahoots creados. <a href="crear-kahoot.html">Crear uno ahora</a></p>';
        return;
    }
    
    container.innerHTML = kahoots.map(kahoot => `
        <div class="kahoot-card" data-codigo="${kahoot.codigo}">
            <div class="kahoot-card-header">
                <h3>${kahoot.titulo}</h3>
                <span class="kahoot-code">#${kahoot.codigo}</span>
            </div>
            <p class="kahoot-description">${kahoot.descripcion || 'Sin descripción'}</p>
            <div class="kahoot-stats">
                <span>📝 ${kahoot.total_preguntas} preguntas</span>
            </div>
            <button class="btn btn-primary" onclick="seleccionarKahoot('${kahoot.codigo}')">
                Usar este Kahoot
            </button>
        </div>
    `).join('');
}

function usarCodigoManual() {
    const codigo = document.getElementById('manual-code').value.trim();
    if (codigo.length === 6) {
        seleccionarKahoot(codigo);
    } else {
        alert('Por favor ingresa un código de 6 dígitos');
    }
}

// Seleccionar un kahoot y crear partida
async function seleccionarKahoot(codigo) {
    try {
        const response = await fetch('php/crear-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ kahoot_codigo: codigo })
        });
        
        const data = await response.json();
        
        if (data.exito) {
            partidaPIN = data.pin;
            kahootSeleccionado = data.kahoot;
            mostrarSalaEspera();
            iniciarPolling();
        } else {
            alert('Error: ' + data.mensaje);
        }
    } catch (error) {
        console.error('Error al crear partida:', error);
        alert('Error al crear la partida');
    }
}

function mostrarSalaEspera() {
    document.getElementById('select-kahoot-section').style.display = 'none';
    document.getElementById('waiting-room-section').style.display = 'block';
    
    document.getElementById('game-pin').textContent = partidaPIN;
    document.getElementById('kahoot-title-display').textContent = kahootSeleccionado.titulo;
    document.getElementById('kahoot-questions-count').textContent = 
        `${kahootSeleccionado.total_preguntas} pregunta${kahootSeleccionado.total_preguntas !== 1 ? 's' : ''}`;
}

// Polling para actualizar lista de jugadores
function iniciarPolling() {
    pollingInterval = setInterval(actualizarEstado, 1500);
    actualizarEstado(); // Primera actualización inmediata
}

async function actualizarEstado() {
    if (!partidaPIN) return;
    
    try {
        const response = await fetch(`php/estado-partida.php?pin=${partidaPIN}`);
        const data = await response.json();
        
        if (data.exito) {
            actualizarListaJugadores(data.partida.jugadores);
            
            // Si el juego ya está en curso (alguien más lo inició)
            if (data.partida.estado === 'jugando' && 
                document.getElementById('game-in-progress-section').style.display === 'none') {
                iniciarVistaJuego(data.partida);
            }
            
            // Actualizar respuestas en tiempo real
            if (data.partida.estado === 'jugando') {
                actualizarRespuestasEnTiempoReal(data.partida);
            }
        }
    } catch (error) {
        console.error('Error al actualizar estado:', error);
    }
}

function actualizarListaJugadores(jugadores) {
    const playersList = document.getElementById('players-list');
    const playersCount = document.getElementById('players-count');
    const minPlayers = document.getElementById('min-players');
    const startBtn = document.getElementById('start-game-btn');
    
    playersCount.textContent = jugadores.length;
    minPlayers.textContent = jugadores.length;
    
    if (jugadores.length === 0) {
        playersList.innerHTML = '<p class="no-players">Esperando jugadores...</p>';
        startBtn.disabled = true;
    } else {
        playersList.innerHTML = jugadores.map((jugador, index) => `
            <div class="player-card">
                <div class="player-avatar">${jugador.nombre.charAt(0).toUpperCase()}</div>
                <div class="player-name">${jugador.nombre}</div>
                <div class="player-status">✓ Conectado</div>
            </div>
        `).join('');
        startBtn.disabled = false;
    }
}

// Cancelar partida
async function cancelarPartida() {
    if (!confirm('¿Seguro que quieres cancelar la partida?')) return;
    
    try {
        await fetch('php/cancelar-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ pin: partidaPIN })
        });
        
        clearInterval(pollingInterval);
        window.location.reload();
    } catch (error) {
        console.error('Error al cancelar:', error);
    }
}

// Iniciar el juego
async function iniciarJuego() {
    try {
        const response = await fetch('php/iniciar-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ pin: partidaPIN })
        });
        
        const data = await response.json();
        
        if (data.exito) {
            iniciarVistaJuego(data.partida);
        } else {
            alert('Error al iniciar juego: ' + data.mensaje);
        }
    } catch (error) {
        console.error('Error al iniciar juego:', error);
    }
}

function iniciarVistaJuego(partida) {
    document.getElementById('waiting-room-section').style.display = 'none';
    document.getElementById('game-in-progress-section').style.display = 'block';
    
    preguntaActual = partida.pregunta_actual || 0;
    mostrarPreguntaActual(partida);
}

async function mostrarPreguntaActual(partida) {
    // Obtener la pregunta actual
    const response = await fetch(`php/obtener-pregunta-host.php?pin=${partidaPIN}&pregunta=${preguntaActual}`);
    const data = await response.json();
    
    if (!data.exito) {
        mostrarResultadosFinales();
        return;
    }
    
    const pregunta = data.pregunta;
    
    document.getElementById('current-q-num').textContent = preguntaActual + 1;
    document.getElementById('total-q-num').textContent = kahootSeleccionado.total_preguntas;
    document.getElementById('current-question-text').textContent = pregunta.pregunta;
    
    // Mostrar respuestas
    pregunta.respuestas.forEach((respuesta, index) => {
        document.getElementById(`answer-display-${index + 1}`).textContent = respuesta.texto;
        document.getElementById(`answer-count-${index + 1}`).textContent = '0';
        
        // Resaltar la correcta
        const answerDiv = document.querySelector(`.answer-display:nth-child(${index + 1})`);
        if (respuesta.correcta) {
            answerDiv.classList.add('correct-answer');
        } else {
            answerDiv.classList.remove('correct-answer');
        }
    });
    
    // Iniciar timer
    tiempoRestante = pregunta.tiempo;
    iniciarTimer();
    
    // Ocultar botón siguiente y leaderboard
    document.getElementById('next-question-btn').style.display = 'none';
    document.getElementById('leaderboard-section').style.display = 'none';
}

function iniciarTimer() {
    document.getElementById('timer-big').textContent = tiempoRestante;
    
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        tiempoRestante--;
        document.getElementById('timer-big').textContent = tiempoRestante;
        
        if (tiempoRestante <= 0) {
            clearInterval(timerInterval);
            finalizarPregunta();
        }
    }, 1000);
}

function actualizarRespuestasEnTiempoReal(partida) {
    if (!partida.respuestas_actuales) return;
    
    // Contar respuestas por cada opción
    const conteos = [0, 0, 0, 0];
    partida.respuestas_actuales.forEach(resp => {
        if (resp.respuesta_id >= 1 && resp.respuesta_id <= 4) {
            conteos[resp.respuesta_id - 1]++;
        }
    });
    
    conteos.forEach((count, index) => {
        const countElement = document.getElementById(`answer-count-${index + 1}`);
        if (countElement) {
            countElement.textContent = count;
        }
    });
}

async function finalizarPregunta() {
    // Mostrar leaderboard
    const response = await fetch(`php/obtener-leaderboard.php?pin=${partidaPIN}`);
    const data = await response.json();
    
    if (data.exito) {
        mostrarLeaderboard(data.jugadores);
    }
    
    // Mostrar botón siguiente
    document.getElementById('next-question-btn').style.display = 'block';
}

function mostrarLeaderboard(jugadores) {
    const leaderboardSection = document.getElementById('leaderboard-section');
    const leaderboardList = document.getElementById('leaderboard-list');
    
    leaderboardSection.style.display = 'block';
    
    jugadores.sort((a, b) => b.puntos - a.puntos);
    
    leaderboardList.innerHTML = jugadores.slice(0, 5).map((jugador, index) => `
        <div class="leaderboard-item">
            <div class="leaderboard-rank">${index + 1}</div>
            <div class="leaderboard-name">${jugador.nombre}</div>
            <div class="leaderboard-points">${jugador.puntos} pts</div>
        </div>
    `).join('');
}

async function siguientePregunta() {
    preguntaActual++;
    
    // Verificar si hay más preguntas
    if (preguntaActual >= kahootSeleccionado.total_preguntas) {
        await finalizarJuego();
        return;
    }
    
    // Avanzar pregunta en el servidor
    try {
        await fetch('php/siguiente-pregunta.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ pin: partidaPIN, pregunta: preguntaActual })
        });
        
        const response = await fetch(`php/estado-partida.php?pin=${partidaPIN}`);
        const data = await response.json();
        
        if (data.exito) {
            mostrarPreguntaActual(data.partida);
        }
    } catch (error) {
        console.error('Error al avanzar pregunta:', error);
    }
}

async function finalizarJuego() {
    try {
        await fetch('php/finalizar-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ pin: partidaPIN })
        });
        
        mostrarResultadosFinales();
    } catch (error) {
        console.error('Error al finalizar:', error);
    }
}

async function mostrarResultadosFinales() {
    clearInterval(pollingInterval);
    clearInterval(timerInterval);
    
    const response = await fetch(`php/obtener-leaderboard.php?pin=${partidaPIN}`);
    const data = await response.json();
    
    document.getElementById('game-in-progress-section').style.display = 'none';
    document.getElementById('final-results-section').style.display = 'block';
    
    if (data.exito) {
        const jugadores = data.jugadores.sort((a, b) => b.puntos - a.puntos);
        const podium = document.getElementById('final-podium');
        
        podium.innerHTML = jugadores.slice(0, 3).map((jugador, index) => {
            const medals = ['🥇', '🥈', '🥉'];
            return `
                <div class="podium-place place-${index + 1}">
                    <div class="medal">${medals[index]}</div>
                    <div class="podium-name">${jugador.nombre}</div>
                    <div class="podium-points">${jugador.puntos} puntos</div>
                </div>
            `;
        }).join('');
    }
}
