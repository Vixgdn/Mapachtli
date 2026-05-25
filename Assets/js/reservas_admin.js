// ======================================================
// TABLA
// ======================================================

const reservasTableBody =
    document.getElementById(
        "reservasTableBody"
    );

// ======================================================
// ALERT
// ======================================================

const alertBox =
    document.getElementById(
        "alertBox"
    );

// ======================================================
// CARGAR RESERVAS
// ======================================================

async function cargarReservas() {

    try {

        const response =
            await fetch(
                "../Controlador/MisReservasController.php"
            );

        const data =
            await response.json();

        console.log(data);

        reservasTableBody.innerHTML = "";

        // ==================================================
        // VALIDAR
        // ==================================================

        if (

            data.success
            &&
            data.reservas.length > 0

        ) {

            data.reservas.forEach(r => {

                reservasTableBody.innerHTML += `

                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">

                        <!-- ID -->
                        <td class="p-4 text-gray-500 font-mono">

                            #${r.id}

                        </td>

                        <!-- LIBRO -->
                        <td class="p-4 font-bold text-slate-700">

                            ${r.libro}

                        </td>

                        <!-- USER -->
                        <td class="p-4 text-blue-600 font-semibold">

                            ${r.usuario}

                        </td>

                        <!-- FECHA -->
                        <td class="p-4 text-gray-500">

                            ${r.fecha_reserva}

                        </td>

                        <!-- BTN -->
                        <td class="p-4 text-center">

                            <button
                                onclick="aprobarReserva(${r.id})"
                                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl shadow-lg transition">

                                Aprobar

                            </button>

                        </td>

                    </tr>

                `;
            });

        } else {

            reservasTableBody.innerHTML = `

                <tr>

                    <td colspan="5"
                        class="text-center p-10 text-gray-500 text-xl">

                        📚 No hay reservas pendientes

                    </td>

                </tr>

            `;
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// APROBAR
// ======================================================

async function aprobarReserva(id) {

    const confirmar =
        confirm(
            "¿Aprobar reserva?"
        );

    if (!confirmar) return;

    const formData =
        new FormData();

    formData.append(
        "accion",
        "aprobar"
    );

    formData.append(
        "id",
        id
    );

    try {

        const response =
            await fetch(
                "../Controlador/MisReservasController.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        console.log(data);

        // ==============================================
        // AUDIO
        // ==============================================

        const audio =
            new Audio(
                "../Assets/audio/notificacion.mp3"
            );

        audio.play();

        // ==============================================
        // OK
        // ==============================================

        if (

            data.success

        ) {

            alertBox.classList.remove(
                "hidden"
            );

            alertBox.innerHTML =
                "✅ Reserva aprobada correctamente";

            cargarReservas();

        } else {

            alert(
                "❌ " +
                data.mensaje
            );
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// VOZ
// ======================================================

function toggleVoiceCommand() {

    const SpeechRecognition =
        window.SpeechRecognition
        ||
        window.webkitSpeechRecognition;

    if (!SpeechRecognition) {

        alert(
            "Tu navegador no soporta voz"
        );

        return;
    }

    const recognition =
        new SpeechRecognition();

    recognition.lang =
        'es-MX';

    recognition.start();

    alert(
        "🎤 Escuchando..."
    );
}

// ======================================================
// INIT
// ======================================================

window.onload = () => {

    cargarReservas();
};