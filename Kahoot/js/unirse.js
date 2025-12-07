// ==========================================
// UNIRSE AL KAHOOT - Modo Multijugador
// ==========================================

// Variables globales
let partidaPIN = null;
let jugadorID = null;
let partidaInfo = null;
let pollingInterval = null;

// Elementos del DOM
const gameCodeInput = document.getElementById('game-code');
const joinBtn = document.getElementById('join-btn');
const codeError = document.getElementById('code-error');
const nameSection = document.getElementById('name-section');
const kahootTitle = document.getElementById('kahoot-title');
const playerNameInput = document.getElementById('player-name');
const startGameBtn = document.getElementById('start-game-btn');
const waitingSection = document.getElementById('waiting-section');
const leaveGameBtn = document.getElementById('leave-game-btn');

// ==========================================
// Event Listeners
// ==========================================

// Solo números en el input
gameCodeInput.addEventListener('input', (e) => {
    e.target.value = e.target.value.replace(/[^0-9]/g, '');
    codeError.textContent = '';
});

// Enter en el input de código
gameCodeInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        verificarPIN();
    }
});

// Botón verificar PIN
joinBtn.addEventListener('click', verificarPIN);

// Enter en el input de nombre
playerNameInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        unirseAPartida();
    }
});

// Botón unirse
startGameBtn.addEventListener('click', unirseAPartida);

// Botón salir
leaveGameBtn.addEventListener('click', salirDePartida);

// ==========================================
// Funciones
// ==========================================

async function verificarPIN() {
    const codigo = gameCodeInput.value.trim();
    
    if (codigo.length !== 6) {
        codeError.textContent = 'El PIN debe tener 6 dígitos';
        return;
    }

    joinBtn.disabled = true;
    joinBtn.textContent = 'Verificando...';
    codeError.textContent = '';

    try {
        const response = await fetch(`php/estado-partida.php?pin=${codigo}`);
        const data = await response.json();

        if (data.exito) {
            if (data.partida.estado !== 'esperando') {
                codeError.textContent = 'Esta partida ya comenzó';
                joinBtn.disabled = false;
                joinBtn.textContent = 'Verificar PIN';
                return;
            }

            // PIN válido
            partidaPIN = codigo;
            partidaInfo = data.partida;
            mostrarSeccionNombre();
        } else {
            codeError.textContent = 'PIN incorrecto';
            joinBtn.disabled = false;
            joinBtn.textContent = 'Verificar PIN';
        }
    } catch (error) {
        console.error('Error:', error);
        codeError.textContent = 'Error al verificar el PIN';
        joinBtn.disabled = false;
        joinBtn.textContent = 'Verificar PIN';
    }
}

function mostrarSeccionNombre() {
    codeError.style.display = 'none';
    nameSection.style.display = 'block';
    kahootTitle.textContent = partidaInfo.kahoot_titulo;
    playerNameInput.focus();
    joinBtn.style.display = 'none';
    gameCodeInput.disabled = true;
}

async function unirseAPartida() {
    const nombre = playerNameInput.value.trim();
    
    if (nombre.length < 2) {
        alert('El nombre debe tener al menos 2 caracteres');
        return;
    }

    startGameBtn.disabled = true;
    startGameBtn.textContent = 'Uniéndose...';

    try {
        const response = await fetch('php/unirse-partida.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                pin: partidaPIN,
                nombre: nombre
            })
        });

        const data = await response.json();

        if (data.exito) {
            jugadorID = data.jugador_id;
            
            // Guardar en sessionStorage
            sessionStorage.setItem('partida_pin', partidaPIN);
            sessionStorage.setItem('jugador_id', jugadorID);
            sessionStorage.setItem('jugador_nombre', nombre);
            
            mostrarSalaEspera();
            iniciarPollingJugador();
        } else {
            alert('Error: ' + data.mensaje);
            startGameBtn.disabled = false;
            startGameBtn.textContent = 'Unirse a la Partida';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al unirse a la partida');
        startGameBtn.disabled = false;
        startGameBtn.textContent = 'Unirse a la Partida';
    }
}

function mostrarSalaEspera() {
    nameSection.style.display = 'none';
    waitingSection.style.display = 'block';
}

// Polling para esperar que inicie el juego
function iniciarPollingJugador() {
    pollingInterval = setInterval(verificarEstadoPartida, 1500);
    verificarEstadoPartida();
}

async function verificarEstadoPartida() {
    if (!partidaPIN) return;

    try {
        const response = await fetch(`php/estado-partida.php?pin=${partidaPIN}`);
        const data = await response.json();

        if (data.exito) {
            const partida = data.partida;
            
            // Actualizar lista de jugadores
            actualizarListaJugadores(partida.jugadores);
            
            // Si el juego inició, redirigir
            if (partida.estado === 'jugando') {
                clearInterval(pollingInterval);
                window.location.href = 'juego-multijugador.html';
            }
            
            // Si la partida fue cancelada
            if (partida.estado === 'finalizada') {
                clearInterval(pollingInterval);
                alert('La partida fue cancelada por el host');
                window.location.href = 'index.html';
            }
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function actualizarListaJugadores(jugadores) {
    document.getElementById('players-waiting').textContent = 
        `${jugadores.length} jugador${jugadores.length !== 1 ? 'es' : ''} conectado${jugadores.length !== 1 ? 's' : ''}`;
    
    const listaDiv = document.getElementById('players-list-waiting');
    listaDiv.innerHTML = jugadores.map(j => `
        <div class="player-chip ${j.id === jugadorID ? 'player-me' : ''}">
            ${j.nombre} ${j.id === jugadorID ? '(Tú)' : ''}
        </div>
    `).join('');
}

function salirDePartida() {
    if (confirm('¿Seguro que quieres salir de la partida?')) {
        clearInterval(pollingInterval);
        sessionStorage.clear();
        window.location.href = 'index.html';
    }
}
