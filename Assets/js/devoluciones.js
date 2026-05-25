// ======================================================
// BUSCAR USUARIO
// ======================================================

async function searchUser() {

    const usuario_id =
        document.getElementById(
            "userSearch"
        ).value;

    if (!usuario_id) {

        showStatus(
            "error",
            "Ingresa un ID usuario"
        );

        return;
    }

    try {

        const response =
            await fetch(
                `../Controlador/DevolucionesController.php?usuario_id=${usuario_id}`
            );

        const data =
            await response.json();

        console.log(data);

        renderLoans(data);

    } catch(error) {

        console.error(error);

        showStatus(
            "error",
            "Error de conexión"
        );
    }
}

// ======================================================
// RENDER
// ======================================================

function renderLoans(data) {

    const container =
        document.getElementById(
            "userLoansTable"
        );

    // ==================================================
    // VACIO
    // ==================================================

    if (

        !data.success
        ||
        data.prestamos.length === 0

    ) {

        container.innerHTML = `

            <div class="text-center py-12 text-gray-500">

                📚 No hay préstamos pendientes

            </div>

        `;

        return;
    }

    // ==================================================
    // TABLA
    // ==================================================

    let html = `

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-blue-600 text-white">

                        <th class="p-4 text-left">

                            Libro

                        </th>

                        <th class="p-4 text-left">

                            Fecha Préstamo

                        </th>

                        <th class="p-4 text-left">

                            Fecha Devolución

                        </th>

                        <th class="p-4 text-left">

                            Estado

                        </th>

                        <th class="p-4 text-left">

                            Multa

                        </th>

                        <th class="p-4 text-center">

                            Acción

                        </th>

                    </tr>

                </thead>

                <tbody>

    `;

    // ==================================================
    // RECORRER
    // ==================================================

    data.prestamos.forEach(p => {

        // ==============================================
        // FECHAS
        // ==============================================

        const hoy =
            new Date();

        const fechaDev =
            new Date(
                p.fecha_devolucion
            );

        const diferencia =
            Math.ceil(
                (hoy - fechaDev)
                /
                (1000 * 60 * 60 * 24)
            );

        // ==============================================
        // MULTA
        // ==============================================

        let multa = 0;

        let estado =
            "Prestado";

        if (diferencia > 0) {

            multa =
                diferencia * 10;

            estado =
                "Retrasado";
        }

        // ==============================================
        // ROW
        // ==============================================

        html += `

            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">

                <!-- LIBRO -->
                <td class="p-4 font-semibold text-gray-700">

                    ${p.libro}

                </td>

                <!-- PRESTAMO -->
                <td class="p-4 text-gray-600">

                    ${p.fecha_prestamo}

                </td>

                <!-- DEVOLUCION -->
                <td class="p-4 text-gray-600">

                    ${p.fecha_devolucion}

                </td>

                <!-- ESTADO -->
                <td class="p-4">

                    ${
                        estado === "Retrasado"
                        ?
                        `
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">

                            Retrasado

                        </span>
                        `
                        :
                        `
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">

                            Prestado

                        </span>
                        `
                    }

                </td>

                <!-- MULTA -->
                <td class="p-4 font-bold text-red-600">

                    $${multa}

                </td>

                <!-- BTN -->
                <td class="p-4 text-center">

                    <button
                        onclick="devolverLibro(${p.id}, ${multa})"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">

                        Devolver

                    </button>

                </td>

            </tr>

        `;
    });

    html += `

                </tbody>

            </table>

        </div>

    `;

    container.innerHTML =
        html;
}

// ======================================================
// DEVOLVER
// ======================================================

async function devolverLibro(id, multa) {

    let confirmar =
        confirm(

            multa > 0

            ?

            `El usuario tiene una multa de $${multa}. ¿Confirmar devolución?`

            :

            "¿Confirmar devolución?"

        );

    if (!confirmar) return;

    const formData =
        new FormData();

    formData.append(
        "accion",
        "devolver"
    );

    formData.append(
        "id",
        id
    );

    formData.append(
        "multa",
        multa
    );

    try {

        const response =
            await fetch(
                "../Controlador/DevolucionesController.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        console.log(data);

        // ==============================================
        // SONIDO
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

            showStatus(
                "success",
                "Libro devuelto correctamente"
            );

            searchUser();

        } else {

            showStatus(
                "error",
                data.mensaje
            );
        }

    } catch(error) {

        console.error(error);

        showStatus(
            "error",
            "Error del sistema"
        );
    }
}

// ======================================================
// STATUS
// ======================================================

function showStatus(tipo, mensaje) {

    const container =
        document.getElementById(
            "statusContainer"
        );

    const text =
        document.getElementById(
            "statusText"
        );

    const title =
        document.getElementById(
            "statusTitle"
        );

    container.classList.remove(
        "hidden"
    );

    text.textContent =
        mensaje;

    // ==================================================
    // SUCCESS
    // ==================================================

    if (tipo === "success") {

        container.className =
            "mb-6 p-4 rounded-xl border flex items-start gap-3 bg-green-100 border-green-300 text-green-700";

        title.textContent =
            "Correcto";
    }

    // ==================================================
    // ERROR
    // ==================================================

    if (tipo === "error") {

        container.className =
            "mb-6 p-4 rounded-xl border flex items-start gap-3 bg-red-100 border-red-300 text-red-700";

        title.textContent =
            "Error";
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

    recognition.onresult =
        function(event) {

            const texto =
                event.results[0][0].transcript;

            document.getElementById(
                "userSearch"
            ).value =
                texto.replace(/\D/g, '');

            searchUser();
        };
}