// ======================================================
// VARIABLES
// ======================================================

let usuarioActual = null;

// ======================================================
// MOSTRAR CHAT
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
// CARGAR LIBROS
// ======================================================

async function cargarLibros() {

    try {

        // ======================================================
        // FETCH CONTROLADOR
        // ======================================================

        const response =
            await fetch(
                "../Controlador/UsuarioMenuController.php"
            );

        const data =
            await response.json();

        console.log(
            "DATA:",
            data
        );

        // ======================================================
        // VALIDAR SESION
        // ======================================================

        if (!data.success) {

            window.location.href =
                "login.html";

            return;
        }

        // ======================================================
        // USUARIO
        // ======================================================

        usuarioActual =
            data.usuario;

        // ======================================================
        // MOSTRAR NOMBRE
        // ======================================================

        const nombreUsuario =
            document.getElementById(
                "nombreUsuario"
            );

        if (

            nombreUsuario &&
            usuarioActual

        ) {

            nombreUsuario.innerHTML =
                `👋 ${usuarioActual.nombre}`;
        }

        // ======================================================
        // CONTENEDOR
        // ======================================================

        const contenedor =
            document.getElementById(
                "contenedorLibros"
            );

        contenedor.innerHTML = "";

        // ======================================================
        // VALIDAR LIBROS
        // ======================================================

        if (

            data.libros &&
            data.libros.length > 0

        ) {

            data.libros.forEach(libro => {

                contenedor.innerHTML += `

                    <article class="bg-white rounded-3xl overflow-hidden shadow-2xl hover:-translate-y-3 hover:shadow-fuchsia-300/50 transition-all duration-300">

                        <!-- IMG -->
                        <div class="bg-gradient-to-r from-fuchsia-600 to-indigo-700 h-44 flex items-center justify-center text-white text-7xl">

                            📘

                        </div>

                        <!-- BODY -->
                        <div class="p-6">

                            <h3 class="text-3xl font-extrabold text-purple-700 mb-4">

                                ${libro.title}

                            </h3>

                            <div class="space-y-3 text-gray-700">

                                <p>

                                    <b>👨‍💻 Autor:</b>

                                    ${libro.author}

                                </p>

                                <p>

                                    <b>📂 Categoría:</b>

                                    ${libro.categoria}

                                </p>

                                <p>

                                    <b>📦 Disponibles:</b>

                                    ${libro.nums}

                                </p>

                                <p>

                                    <b>📖 Estado:</b>

                                    ${libro.estado}

                                </p>

                            </div>

                            <!-- BOTON -->
                            <button
                                data-id="${libro.id}"
                                class="btnReservar mt-6 w-full bg-gradient-to-r from-fuchsia-600 to-indigo-700 text-white py-4 rounded-2xl font-bold hover:scale-105 transition-all duration-300 shadow-lg">

                                Reservar Libro

                            </button>

                        </div>

                    </article>

                `;
            });

            // ======================================================
            // ACTIVAR BOTONES
            // ======================================================

            activarBotonesReserva();

        } else {

            contenedor.innerHTML = `

                <div class="text-red-500 text-3xl font-bold text-center col-span-full">

                    No hay libros registrados

                </div>

            `;
        }

    } catch(error) {

        console.log(
            "Error cargando libros:",
            error
        );
    }
}

// ======================================================
// ACTIVAR BOTONES
// ======================================================

function activarBotonesReserva() {

    document
        .querySelectorAll(".btnReservar")
        .forEach(btn => {

            btn.addEventListener(
                "click",
                function() {

                    const libroId =
                        this.dataset.id;

                    reservarLibro(
                        libroId
                    );
                }
            );
        });
}

// ======================================================
// RESERVAR LIBRO
// ======================================================

async function reservarLibro(libroId) {

    try {

        const formData =
            new FormData();

        formData.append(
            "libro_id",
            libroId
        );

        const response =
            await fetch(
                "../Controlador/reservar_libro.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        console.log(
            "Reserva:",
            data
        );

        if (data.success) {

            alert(
                "✅ " + data.mensaje
            );

        } else {

            alert(
                "❌ " + data.mensaje
            );
        }

    } catch(error) {

        console.log(
            "Error reserva:",
            error
        );

        alert(
            "❌ Error realizando reserva."
        );
    }
}

// ======================================================
// ENVIAR MENSAJE IA
// ======================================================

async function enviarMensaje() {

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

    // ======================================================
    // USER
    // ======================================================

    chat.innerHTML += `

        <div class="bg-gradient-to-r from-fuchsia-600 to-indigo-700 text-white p-4 rounded-2xl ml-auto max-w-[85%] shadow-lg">

            ${mensaje}

        </div>

    `;

    input.value = "";

    chat.scrollTop =
        chat.scrollHeight;

    // ======================================================
    // LOADING
    // ======================================================

    chat.innerHTML += `

        <div id="loadingIA"
             class="bg-white text-gray-700 p-4 rounded-2xl max-w-[85%] shadow-lg border border-purple-100">

            🤖 Pensando...

        </div>

    `;

    chat.scrollTop =
        chat.scrollHeight;

    try {

        const formData =
            new FormData();

        formData.append(
            "mensaje",
            mensaje
        );

        const response =
            await fetch(
                "../Controlador/chat_usuario.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        // ======================================================
        // ELIMINAR LOADING
        // ======================================================

        const loading =
            document.getElementById(
                "loadingIA"
            );

        if (loading) {

            loading.remove();
        }

        // ======================================================
        // RESPUESTA IA
        // ======================================================

        chat.innerHTML += `

            <div class="bg-white text-gray-700 p-4 rounded-2xl max-w-[85%] shadow-lg border border-purple-100">

                🤖 ${data.respuesta}

            </div>

        `;

    } catch(error) {

        console.log(
            "Error IA:",
            error
        );

        const loading =
            document.getElementById(
                "loadingIA"
            );

        if (loading) {

            loading.remove();
        }

        chat.innerHTML += `

            <div class="bg-red-100 text-red-600 p-4 rounded-2xl max-w-[85%] shadow-lg">

                ❌ Error de conexión con la IA.

            </div>

        `;
    }

    chat.scrollTop =
        chat.scrollHeight;
}

// ======================================================
// ENTER
// ======================================================

document
    .getElementById(
        "chatInput"
    )
    .addEventListener(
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
// INICIAR
// ======================================================

window.onload = () => {

    cargarLibros();
};