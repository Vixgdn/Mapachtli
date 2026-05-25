// ======================================================
// VARIABLES
// ======================================================

let adminActual = null;

let recognition;

// ======================================================
// VALIDAR SESION
// ======================================================

async function validarSesionAdmin() {

    try {

        // ==================================================
        // VALIDAR LOGIN
        // ==================================================

        const response =
            await fetch(
                "../Controlador/check_admin_session.php"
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
        // ADMIN
        // ==================================================

        adminActual =
            data.usuario;

        // ==================================================
        // MOSTRAR NOMBRE
        // ==================================================

        const nombreAdmin =
            document.getElementById(
                "nombreAdmin"
            );

        if (

            nombreAdmin
            &&
            adminActual

        ) {

            nombreAdmin.innerHTML =
                `👨‍💼 ${adminActual.nombre}`;
        }

        // ==================================================
        // DASHBOARD
        // ==================================================

        cargarDashboard();

        return true;

    } catch(error) {

        console.error(error);

        window.location.href =
            "login.html";

        return false;
    }
}

// ======================================================
// CARGAR DASHBOARD
// ======================================================

async function cargarDashboard() {

    try {

        const response =
            await fetch(
                "../Controlador/AdminMenuController.php"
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
    // USUARIOS
    // ==================================================

    const totalUsuarios =
        document.getElementById(
            "totalUsuarios"
        );

    if (totalUsuarios) {

        totalUsuarios.innerHTML =
            dashboard.usuarios;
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
}

// ======================================================
// CHATBOT
// ======================================================

function toggleChat() {

    document
        .getElementById(
            "chatContainer"
        )
        .classList
        .toggle("hidden");
}

// ======================================================
// RESPUESTAS IA
// ======================================================

const respuestas = {

    libro:
        "📚 Puedes administrar libros desde Agregar Libro o Editar Libros.",

    usuarios:
        "👥 Puedes editar usuarios desde el panel Editar Usuarios.",

    bibliotecario:
        "👨‍🏫 Puedes registrar bibliotecarios desde el panel correspondiente.",

    prestamo:
        "📖 El módulo de préstamos permite registrar y controlar libros prestados.",

    devolucion:
        "🔄 Las devoluciones actualizan automáticamente el estado del libro.",

    multa:
        "💰 Las multas se calculan automáticamente por retraso.",

    reservas:
        "⏰ Puedes revisar las reservas pendientes desde el módulo Reservas.",

    almacen:
        "📦 El almacén controla el inventario completo de libros.",

    reportes:
        "📑 Los reportes muestran incidencias y movimientos del sistema.",

    estadisticas:
        "📊 Las estadísticas muestran gráficas y análisis de préstamos.",

    configuracion:
        "⚙️ Configuración permite personalizar el sistema.",

    mysql:
        "🗄️ Verifica que MySQL esté iniciado correctamente en XAMPP.",

    apache:
        "🌐 Apache debe estar activo para que funcione el sistema.",

    error:
        "⚠️ Revisa Apache, MySQL o la conexión con la base de datos.",

    chatbot:
        "🤖 Soy MAPACHTLI IA ADMIN.",

    ayuda:
        "💡 Puedo ayudarte con libros, préstamos, usuarios, multas y reportes.",

    gracias:
        "😊 ¡De nada administrador!",

    hola:
        "👋 Hola administrador, ¿qué deseas hacer hoy?"
};

// ======================================================
// ENVIAR MENSAJE
// ======================================================

function enviarMensaje() {

    const input =
        document.getElementById(
            "chatInput"
        );

    const mensaje =
        input.value.trim();

    if (!mensaje) return;

    const chat =
        document.getElementById(
            "chatMessages"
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
        "🤖 No encontré información relacionada.";

    // ==================================================
    // RESPUESTA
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
                "loadingIA"
            );

        if (loading) {

            loading.remove();
        }

        chat.innerHTML += `

            <div class="bg-gray-200 text-slate-700 p-4 rounded-2xl max-w-[85%] shadow-lg">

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

    input.value = "";
}

// ======================================================
// ENTER
// ======================================================

document
    .getElementById(
        "chatInput"
    )
    ?.addEventListener(
        "keypress",
        function(e) {

            if (

                e.key === "Enter"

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
            "notificationSound"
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
        "es-MX";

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
        "es-MX";

    recognition.continuous =
        true;

    recognition.interimResults =
        false;

    // ==================================================
    // STATUS
    // ==================================================

    const status =
        document.getElementById(
            "voiceStatus"
        );

    if (status) {

        status.innerHTML =
            "🎙️ Escuchando...";
    }

    // ==================================================
    // ICON
    // ==================================================

    const icon =
        document.getElementById(
            "voiceIcon"
        );

    if (icon) {

        icon.classList.add(
            "animate-pulse"
        );
    }

    // ==================================================
    // RESULTADOS
    // ==================================================

    recognition.onresult =
        function(event) {

            const texto =
                event.results[
                    event.results.length - 1
                ][0].transcript;

            const resultado =
                document.getElementById(
                    "voiceResult"
                );

            if (resultado) {

                resultado.classList.remove(
                    "hidden"
                );

                resultado.innerHTML =
                    `🎤 ${texto}`;
            }

            responderVoz(
                texto
            );
        };

    recognition.start();

    reproducirSonido();
}

// ======================================================
// DESACTIVAR VOZ
// ======================================================

function desactivarVoz() {

    if (recognition) {

        recognition.stop();

        const status =
            document.getElementById(
                "voiceStatus"
            );

        if (status) {

            status.innerHTML =
                "🛑 Inactivo";
        }

        const icon =
            document.getElementById(
                "voiceIcon"
            );

        if (icon) {

            icon.classList.remove(
                "animate-pulse"
            );
        }
    }
}

// ======================================================
// COMANDOS
// ======================================================

function responderVoz(texto) {

    texto =
        texto.toLowerCase();

    const rutas = {

        "agregar libro":
            "agregar_libro.html",

        "editar libros":
            "gestion_libros.html",

        "prestamos":
            "prestamo.html",

        "devoluciones":
            "devoluciones.html",

        "reservas":
            "gestion_reservas.html",

        "usuarios":
            "editar_usuarios.html",

        "bibliotecarios":
            "editar_bibliotecario.html",

        "reportes":
            "reportes.html",

        "estadisticas":
            "estadisticas.html",

        "configuracion":
            "configuracion.html"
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

    const acceso =
        await validarSesionAdmin();

    if (!acceso) return;

    console.log(
        "✅ MAPACHTLI IA ADMIN INICIADO"
    );
};