// ======================================================
// JS CARGADO
// ======================================================

console.log(
    "✅ agregar_libro.js cargado"
);

// ======================================================
// ELEMENTOS
// ======================================================

const form =
    document.getElementById(
        "bookForm"
    );

const alerta =
    document.getElementById(
        "alerta"
    );

const booksContainer =
    document.getElementById(
        "booksContainer"
    );

// ======================================================
// VALIDAR
// ======================================================

if (!form) {

    console.error(
        "❌ No existe #bookForm"
    );
}

// ======================================================
// SUBMIT
// ======================================================

form.addEventListener(
    "submit",
    async function(e) {

        e.preventDefault();

        console.log(
            "✅ FORMULARIO ENVIADO"
        );

        // ==================================================
        // DATOS
        // ==================================================

        const formData =
            new FormData(form);

        try {

            // ==================================================
            // FETCH
            // ==================================================

            const response =
                await fetch(
                    "../Controlador/agregar_libro_controller.php",
                    {
                        method: "POST",
                        body: formData
                    }
                );

            const data =
                await response.json();

            console.log(data);

            // ==================================================
            // SUCCESS
            // ==================================================

            if (

                data.success

            ) {

                // ALERTA
                if (alerta) {

                    alerta.classList.remove(
                        "hidden"
                    );

                    alerta.innerHTML =
                        "✅ Libro agregado correctamente";
                }

                // RESET
                form.reset();

                // RECARGAR
                cargarLibros();

            } else {

                alert(
                    "❌ " +
                    data.mensaje
                );
            }

        } catch(error) {

            console.error(error);

            alert(
                "❌ Error de conexión"
            );
        }
    }
);

// ======================================================
// CARGAR LIBROS
// ======================================================

async function cargarLibros() {

    try {

        const response =
            await fetch(
                "../Controlador/agregar_libro_controller.php"
            );

        const data =
            await response.json();

        console.log(data);

        // ==================================================
        // VALIDAR
        // ==================================================

        if (!booksContainer) {

            console.error(
                "❌ No existe #booksContainer"
            );

            return;
        }

        booksContainer.innerHTML = "";

        // ==================================================
        // LIBROS
        // ==================================================

        if (

            data.books &&
            data.books.length > 0

        ) {

            data.books.forEach(book => {

                booksContainer.innerHTML += `

                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition-all duration-300">

                        <!-- IMG -->
                        <img
                            src="../Assets/img/libros/${book.cover_image}"
                            class="w-full h-64 object-cover"
                        >

                        <!-- BODY -->
                        <div class="p-6">

                            <h3 class="text-2xl font-extrabold text-slate-700 mb-3">

                                ${book.title}

                            </h3>

                            <p class="text-slate-500 mb-2">

                                👨‍💻 ${book.author}

                            </p>

                            <p class="text-slate-500 mb-2">

                                🏢 ${book.edit}

                            </p>

                            <p class="text-slate-500 mb-2">

                                🔢 ${book.isbn}

                            </p>

                            <p class="text-slate-500 mb-2">

                                📦 Disponibles:
                                ${book.nums}

                            </p>

                        </div>

                    </div>

                `;
            });

        } else {

            booksContainer.innerHTML = `

                <div class="col-span-full text-center text-gray-500 text-2xl">

                    📚 No hay libros registrados

                </div>

            `;
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// VOZ
// ======================================================

let recognition;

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
            "❌ Tu navegador no soporta voz"
        );

        return;
    }

    recognition =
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

            alert(
                "🎤 Detectado: " +
                texto
            );
        };
}

// ======================================================
// INIT
// ======================================================

window.onload = () => {

    console.log(
        "✅ SISTEMA INICIADO"
    );

    cargarLibros();
};