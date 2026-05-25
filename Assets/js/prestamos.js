// ======================================================
// ELEMENTOS
// ======================================================

const loansTableBody =
    document.getElementById(
        "loansTableBody"
    );

const usuarioSelect =
    document.getElementById(
        "usuario_id"
    );

const libroSelect =
    document.getElementById(
        "libro_id"
    );

// ======================================================
// CARGAR USUARIOS
// ======================================================

async function cargarUsuarios() {

    try {

        const response =
            await fetch(
                "../Controlador/PrestamosController.php?usuarios=1"
            );

        const data =
            await response.json();

        usuarioSelect.innerHTML = `

            <option value="">
                Selecciona usuario
            </option>

        `;

        data.usuarios.forEach(usuario => {

            usuarioSelect.innerHTML += `

                <option value="${usuario.id}">

                    ${usuario.usuario}

                </option>

            `;
        });

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// CARGAR LIBROS
// ======================================================

async function cargarLibros() {

    try {

        const response =
            await fetch(
                "../Controlador/PrestamosController.php?libros=1"
            );

        const data =
            await response.json();

        libroSelect.innerHTML = `

            <option value="">
                Selecciona libro
            </option>

        `;

        data.libros.forEach(libro => {

            libroSelect.innerHTML += `

                <option value="${libro.id}">

                    ${libro.title}

                </option>

            `;
        });

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// CARGAR PRESTAMOS
// ======================================================

async function cargarPrestamos() {

    try {

        const response =
            await fetch(
                "../Controlador/PrestamosController.php"
            );

        const data =
            await response.json();

        console.log(data);

        loansTableBody.innerHTML = "";

        // ==================================================
        // VALIDAR
        // ==================================================

        if (

            data.success
            &&
            data.prestamos.length > 0

        ) {

            data.prestamos.forEach(p => {

                const entregado =
                    p.estado === 'devuelto';

                // ==========================================
                // FECHA
                // ==========================================

                const hoy =
                    new Date();

                const fechaDev =
                    new Date(
                        p.fecha_devolucion
                    );

                const diferencia =
                    Math.ceil(
                        (fechaDev - hoy)
                        /
                        (1000 * 60 * 60 * 24)
                    );

                let alerta = '';

                // ==========================================
                // ALERTAS
                // ==========================================

                if (

                    !entregado
                    &&
                    diferencia <= 2
                    &&
                    diferencia >= 0

                ) {

                    alerta = `

                        <div class="text-yellow-600 text-xs font-bold mt-2">

                            ⚠️ Próximo a vencer

                        </div>

                    `;
                }

                if (

                    !entregado
                    &&
                    diferencia < 0

                ) {

                    alerta = `

                        <div class="text-red-600 text-xs font-bold mt-2">

                            🚨 Retrasado

                        </div>

                    `;
                }

                // ==========================================
                // TABLA
                // ==========================================

                loansTableBody.innerHTML += `

                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">

                        <!-- USER -->
                        <td class="p-4 font-bold text-slate-700">

                            ${p.usuario}

                        </td>

                        <!-- LIBRO -->
                        <td class="p-4 text-slate-600">

                            ${p.libro}

                        </td>

                        <!-- FECHA -->
                        <td class="p-4 text-slate-500">

                            <div>

                                📅 ${p.fecha_prestamo}

                            </div>

                            <div>

                                ⏳ ${p.fecha_devolucion}

                            </div>

                            ${alerta}

                        </td>

                        <!-- ESTADO -->
                        <td class="p-4 text-center">

                            ${
                                !entregado
                                ?
                                `
                                <button
                                    onclick="devolverLibro(${p.id})"
                                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl shadow">

                                    Devolver

                                </button>
                                `
                                :
                                `
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-bold">

                                    Devuelto

                                </span>
                                `
                            }

                        </td>

                    </tr>

                `;
            });

        } else {

            loansTableBody.innerHTML = `

                <tr>

                    <td colspan="4"
                        class="text-center p-10 text-gray-500 text-xl">

                        📚 No hay préstamos

                    </td>

                </tr>

            `;
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// HACER PRESTAMO
// ======================================================

async function confirmLoan() {

    const usuario_id =
        usuarioSelect.value;

    const libro_id =
        libroSelect.value;

    const fecha_prestamo =
        document.getElementById(
            "loanDate"
        ).value;

    const fecha_devolucion =
        document.getElementById(
            "returnDate"
        ).value;

    // ==================================================
    // VALIDAR
    // ==================================================

    if (

        !usuario_id
        ||
        !libro_id
        ||
        !fecha_prestamo
        ||
        !fecha_devolucion

    ) {

        alert(
            "Completa todos los campos"
        );

        return;
    }

    const formData =
        new FormData();

    formData.append(
        "accion",
        "prestamo"
    );

    formData.append(
        "usuario_id",
        usuario_id
    );

    formData.append(
        "libro_id",
        libro_id
    );

    formData.append(
        "fecha_prestamo",
        fecha_prestamo
    );

    formData.append(
        "fecha_devolucion",
        fecha_devolucion
    );

    try {

        const response =
            await fetch(
                "../Controlador/PrestamosController.php",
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

        // ==============================================
        // OK
        // ==============================================

        if (

            data.success

        ) {

            audio.play();

            alert(
                "✅ Préstamo registrado"
            );

            cargarPrestamos();

            cargarLibros();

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
// DEVOLVER
// ======================================================

async function devolverLibro(id) {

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

    try {

        const response =
            await fetch(
                "../Controlador/PrestamosController.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        if (

            data.success

        ) {

            alert(
                "✅ Libro devuelto"
            );

            cargarPrestamos();

            cargarLibros();
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// FECHA DEVOLUCION
// ======================================================

function calculateReturnDate() {

    const loanDate =
        document.getElementById(
            "loanDate"
        ).value;

    if (!loanDate) return;

    const date =
        new Date(loanDate);

    // 7 DIAS
    date.setDate(
        date.getDate() + 7
    );

    document.getElementById(
        "returnDate"
    ).value =
        date.toISOString()
            .split('T')[0];
}

// ======================================================
// VOZ IA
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

    cargarUsuarios();

    cargarLibros();

    cargarPrestamos();
};