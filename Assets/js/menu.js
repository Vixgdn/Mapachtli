// ======================================================
// CHAT
// ======================================================

function toggleChat() {

    document
        .getElementById(
            'chatContainer'
        )
        .classList
        .toggle('hidden');
}

// ======================================================
// RESPUESTAS IA
// ======================================================

const respuestas = {

    libro:
        "📚 Puedes administrar libros desde Agregar Libro o Editar Libros.",

    usuario:
        "👥 Puedes editar usuarios desde el panel administrativo.",

    prestamo:
        "📖 El módulo de préstamos registra libros entregados.",

    devolucion:
        "🔄 Las devoluciones permiten cerrar préstamos y multas.",

    reporte:
        "📑 Los reportes muestran estadísticas e incidencias.",

    estadistica:
        "📊 Las estadísticas analizan préstamos y usuarios.",

    configuracion:
        "⚙️ Configuración permite modificar parámetros del sistema.",

    mysql:
        "🗄️ Verifica que MySQL esté iniciado en XAMPP.",

    error:
        "⚠️ Revisa Apache, MySQL o la conexión del sistema.",

    ayuda:
        "🤖 Puedo ayudarte con préstamos, usuarios, libros, reportes y configuración."
};

// ======================================================
// ENVIAR MENSAJE
// ======================================================

function enviarMensaje() {

    const input =
        document.getElementById(
            'chatInput'
        );

    const mensaje =
        input.value.trim();

    if (!mensaje) return;

    const chat =
        document.getElementById(
            'chatMessages'
        );

    // USER
    chat.innerHTML += `

        <div class="bg-gradient-to-r from-fuchsia-600 to-indigo-700 text-white p-4 rounded-2xl ml-auto max-w-[85%] shadow-lg">

            ${mensaje}

        </div>

    `;

    const texto =
        mensaje.toLowerCase();

    let respuesta =
        "🤖 No encontré información relacionada.";

    for (const clave in respuestas) {

        if (

            texto.includes(clave)

        ) {

            respuesta =
                respuestas[clave];

            break;
        }
    }

    setTimeout(() => {

        chat.innerHTML += `

            <div class="bg-gray-200 text-slate-700 p-4 rounded-2xl max-w-[85%] shadow">

                ${respuesta}

            </div>

        `;

        hablar(respuesta);

        chat.scrollTop =
            chat.scrollHeight;

    }, 700);

    input.value = '';
}

// ======================================================
// ENTER
// ======================================================

document
    .getElementById(
        'chatInput'
    )
    .addEventListener(
        'keypress',
        function(e) {

            if (

                e.key === 'Enter'

            ) {

                enviarMensaje();
            }
        }
    );

// ======================================================
// VOZ IA
// ======================================================

let recognition;

// ======================================================
// ACTIVAR VOZ
// ======================================================

function activarVoz() {

    const SpeechRecognition =
        window.SpeechRecognition
        ||
        window.webkitSpeechRecognition;

    recognition =
        new SpeechRecognition();

    recognition.lang =
        'es-ES';

    recognition.continuous =
        true;

    recognition.interimResults =
        false;

    // STATUS
    document.getElementById(
        'voiceStatus'
    ).innerHTML =
        'Escuchando...';

    // RESULT
    recognition.onresult =
        function(event) {

            const texto =
                event.results[
                    event.results.length - 1
                ][0].transcript;

            document.getElementById(
                'voiceResult'
            ).classList.remove(
                'hidden'
            );

            document.getElementById(
                'voiceResult'
            ).innerHTML =
                `🎤 ${texto}`;

            responderVoz(
                texto
            );
        };

    recognition.start();
}

// ======================================================
// DESACTIVAR
// ======================================================

function desactivarVoz() {

    if (recognition) {

        recognition.stop();

        document.getElementById(
            'voiceStatus'
        ).innerHTML =
            'Inactivo';
    }
}

// ======================================================
// RESPONDER VOZ
// ======================================================

function responderVoz(texto) {

    texto =
        texto.toLowerCase();

    let respuesta =
        "No encontré información.";

    // ==================================================
    // COMANDOS
    // ==================================================

    if (

        texto.includes('agregar libro')

    ) {

        respuesta =
            'Abriendo agregar libro';

        window.location.href =
            'agregar_libro.html';
    }

    else if (

        texto.includes('prestamos')

    ) {

        respuesta =
            'Abriendo préstamos';

        window.location.href =
            'prestamo.html';
    }

    else if (

        texto.includes('devoluciones')

    ) {

        respuesta =
            'Abriendo devoluciones';

        window.location.href =
            'devoluciones.html';
    }

    else if (

        texto.includes('reportes')

    ) {

        respuesta =
            'Abriendo reportes';

        window.location.href =
            'reportes.html';
    }

    else if (

        texto.includes('usuarios')

    ) {

        respuesta =
            'Abriendo usuarios';

        window.location.href =
            'editar_usuarios.html';
    }

    hablar(
        respuesta
    );
}

// ======================================================
// HABLAR IA
// ======================================================

function hablar(texto) {

    const speech =
        new SpeechSynthesisUtterance(
            texto
        );

    speech.lang =
        'es-MX';

    speech.rate =
        1;

    speech.pitch =
        1;

    window.speechSynthesis.speak(
        speech
    );
}