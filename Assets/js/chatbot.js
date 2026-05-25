// ======================================================
// VARIABLES
// ======================================================

let bibliotecarioActual = null;

let recognition;

// ======================================================
// VALIDAR SESION
// ======================================================

async function validarSesion() {

    try {

        // ==================================================
        // VALIDAR LOGIN
        // ==================================================

        const response =
            await fetch(
                "../Controlador/verificar_sesionBibliotecario.php"
            );

        const data =
            await response.json();

        console.log(
            "SESSION:",
            data
        );

        // ==================================================
        // NO LOGIN
        // ==================================================

        if (!data.success) {

            window.location.href =
                "login.html";

            return false;
        }

        // ==================================================
        // USER
        // ==================================================

        bibliotecarioActual =
            data.usuario;

        // ==================================================
        // MOSTRAR NOMBRE
        // ==================================================

        const nombreBibliotecario =
            document.getElementById(
                "nombreBibliotecario"
            );

        if (

            nombreBibliotecario
            &&
            bibliotecarioActual

        ) {

            nombreBibliotecario.innerHTML =
                `📚 ${bibliotecarioActual.nombre}`;
        }

        // ==================================================
        // DASHBOARD
        // ==================================================

        cargarDashboard();

        return true;

    } catch(error) {

        console.log(
            "Error sesión:",
            error
        );

        window.location.href =
            "login.html";

        return false;
    }
}

// ======================================================
// DASHBOARD
// ======================================================

async function cargarDashboard() {

    try {

        const response =
            await fetch(
                "../Controlador/BibliotecarioMenuController.php"
            );

        const data =
            await response.json();

        console.log(
            "DASHBOARD:",
            data
        );

        if (!data.success) return;

        mostrarDashboard(
            data.dashboard
        );

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// MOSTRAR DASHBOARD
// ======================================================

function mostrarDashboard(dashboard) {

    // ==================================================
    // LIBROS
    // ==================================================

    const totalLibros =
        document.getElementById(
            "totalLibros"
        );

    if (totalLibros) {

        totalLibros.innerHTML =
            dashboard.libros;
    }

    // ==================================================
    // PRESTAMOS
    // ==================================================

    const totalPrestamos =
        document.getElementById(
            "totalPrestamos"
        );

    if (totalPrestamos) {

        totalPrestamos.innerHTML =
            dashboard.prestamos;
    }

    // ==================================================
    // RESERVAS
    // ==================================================

    const totalReservas =
        document.getElementById(
            "totalReservas"
        );

    if (totalReservas) {

        totalReservas.innerHTML =
            dashboard.reservas;
    }

    // ==================================================
    // DEVOLUCIONES
    // ==================================================

    const totalDevoluciones =
        document.getElementById(
            "totalDevoluciones"
        );

    if (totalDevoluciones) {

        totalDevoluciones.innerHTML =
            dashboard.devoluciones;
    }
}

// ======================================================
// MOSTRAR CHAT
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

    prestamo:
        "📖 Para registrar préstamos entra al módulo 'Préstamos'.",

    "como registro un prestamo":
        "📖 Ve al módulo Préstamos, selecciona usuario, libro y fecha.",

    devolucion:
        "🔄 Las devoluciones se registran desde el módulo Devoluciones.",

    multa:
        "💰 Las multas se generan automáticamente por retraso.",

    "no puedo hacer la multa":
        "💰 Verifica que el préstamo esté marcado como retrasado.",

    libro:
        "📚 Puedes agregar, editar o eliminar libros desde el panel principal.",

    reporte:
        "📑 Los reportes muestran incidencias y multas.",

    estadistica:
        "📊 El sistema genera estadísticas automáticas.",

    mysql:
        "🗄️ Revisa que MySQL esté iniciado en XAMPP.",

    "base de datos":
        "🗄️ Verifica Conexion.php y las credenciales.",

    error:
        "⚠️ Revisa Apache, MySQL y la conexión del sistema.",

    login:
        "🔐 Verifica usuario, contraseña y rol.",

    ayuda:
        "🤖 Puedes preguntarme sobre préstamos, devoluciones, multas, reportes o errores.",

    gracias:
        "😊 ¡De nada! Estoy aquí para ayudarte.",

    hola:
        "👋 Hola, soy MAPACHTLI IA Bibliotecario.",

    reservas:
        "📚 Las reservas pueden aprobarse desde el panel reservas.",

    chatbot:
        "🤖 Soy el asistente inteligente MAPACHTLI IA.",

    xampp:
        "🖥️ Verifica que Apache y MySQL estén encendidos.",

    servidor:
        "🌐 Verifica que Apache esté funcionando correctamente."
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

    // ==================================================
    // USER
    // ==================================================

    chat.innerHTML += `

        <div class="bg-gradient-to-r from-fuchsia-600 to-indigo-700 text-white p-4 rounded-2xl ml-auto max-w-[85%] shadow-lg">

            ${mensaje}

        </div>

    `;

    // ==================================================
    // NORMALIZAR
    // ==================================================

    const texto =
        mensaje
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "");

    let respuesta =
        "❌ No encontré información relacionada.";

    // ==================================================
    // BUSCAR RESPUESTA
    // ==================================================

    for (const clave in respuestas) {

        const claveNormalizada =
            clave
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");

        if (

            texto.includes(
                claveNormalizada
            )

        ) {

            respuesta =
                respuestas[clave];

            break;
        }
    }

    // ==================================================
    // LOADING
    // ==================================================

    chat.innerHTML += `

        <div id="loadingIA"
             class="bg-white text-gray-700 p-4 rounded-2xl max-w-[85%] shadow border border-purple-100">

            🤖 Pensando...

        </div>

    `;

    chat.scrollTop =
        chat.scrollHeight;

    // ==================================================
    // RESPUESTA IA
    // ==================================================

    setTimeout(() => {

        const loading =
            document.getElementById(
                'loadingIA'
            );

        if (loading) {

            loading.remove();
        }

        chat.innerHTML += `

            <div class="bg-gray-200 text-slate-700 p-4 rounded-2xl max-w-[85%] shadow">

                ${respuesta}

            </div>

        `;

        hablar(
            respuesta
        );

        reproducirSonido();

        chat.scrollTop =
            chat.scrollHeight;

    }, 700);

    // ==================================================
    // LIMPIAR
    // ==================================================

    input.value = '';
}

// ======================================================
// ENTER
// ======================================================

document
    .getElementById(
        'chatInput'
    )
    ?.addEventListener(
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
// SONIDO
// ======================================================

function reproducirSonido() {

    const audio =
        document.getElementById(
            'notificationSound'
        );

    if (audio) {

        audio.play();
    }
}

// ======================================================
// HABLAR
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

// ======================================================
// ACTIVAR VOZ
// ======================================================

function activarVoz() {

    const SpeechRecognition =
        window.SpeechRecognition
        ||
        window.webkitSpeechRecognition;

    if (!SpeechRecognition) {

        alert(
            "Tu navegador no soporta reconocimiento de voz."
        );

        return;
    }

    recognition =
        new SpeechRecognition();

    recognition.lang =
        'es-MX';

    recognition.continuous =
        true;

    recognition.interimResults =
        false;

    recognition.onresult =
        function(event) {

            const texto =
                event.results[
                    event.results.length - 1
                ][0].transcript;

            responderVoz(
                texto
            );
        };

    recognition.start();

    reproducirSonido();
}

// ======================================================
// COMANDOS
// ======================================================

function responderVoz(texto) {

    texto =
        texto.toLowerCase();

    const rutas = {

        "prestamos":
            "prestamo.html",

        "devoluciones":
            "devoluciones.html",

        "reservas":
            "gestion_reservas.html",

        "usuarios":
            "editar_usuarios.html",

        "reportes":
            "reportes.html"
    };

    for (const comando in rutas) {

        if (

            texto.includes(
                comando
            )

        ) {

            hablar(
                `Abriendo ${comando}`
            );

            reproducirSonido();

            window.location.href =
                rutas[comando];

            return;
        }
    }

    hablar(
        "No encontré una acción relacionada."
    );
}

// ======================================================
// CERRAR SESION
// ======================================================

function cerrarSesion() {

    const confirmar =
        confirm(
            "¿Cerrar sesión?"
        );

    if (!confirmar) return;

    window.location.href =
        "../Controlador/cerrar_sesion.php";
}

// ======================================================
// EVITAR CACHE
// ======================================================

window.history.pushState(
    null,
    null,
    window.location.href
);

window.onpopstate = function() {

    window.history.go(1);
};

// ======================================================
// INIT
// ======================================================

window.onload = async () => {

    const sesionValida =
        await validarSesion();

    if (!sesionValida) return;

    console.log(
        "✅ MAPACHTLI IA BIBLIOTECARIO"
    );
};