// ======================================================
// ELEMENTOS
// ======================================================

const booksTableBody =
    document.getElementById(
        "booksTableBody"
    );

const editModal =
    document.getElementById(
        "editModal"
    );

const editForm =
    document.getElementById(
        "editForm"
    );

// ======================================================
// CARGAR LIBROS
// ======================================================

async function cargarLibros() {

    try {

        const response =
            await fetch(
                "../Controlador/gestion_libros_controller.php"
            );

        const data =
            await response.json();

        console.log(data);

        booksTableBody.innerHTML = "";

        // ==================================================
        // VALIDAR
        // ==================================================

        if (

            data.success
            &&
            data.books.length > 0

        ) {

            data.books.forEach(book => {

                booksTableBody.innerHTML += `

                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition-all duration-300">

                        <!-- IMG -->
                        <td class="p-4">

                            <img
                                src="../Assets/img/libros/${book.cover_image}"
                                class="w-16 h-20 object-cover rounded-xl shadow-lg"
                            >

                        </td>

                        <!-- TITULO -->
                        <td class="p-4 font-bold text-slate-700">

                            ${book.title}

                        </td>

                        <!-- AUTOR -->
                        <td class="p-4 text-slate-600">

                            ${book.author}

                        </td>

                        <!-- DETALLES -->
                        <td class="p-4 text-slate-500">

                            <div>
                                📚 ${book.edit}
                            </div>

                            <div>
                                🔢 ${book.isbn}
                            </div>

                            <div>
                                🏷️ ${book.codigo}
                            </div>

                        </td>

                        <!-- STOCK -->
                        <td class="p-4">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-bold">

                                ${book.nums}

                            </span>

                        </td>

                        <!-- ACCIONES -->
                        <td class="p-4 flex gap-3 justify-center">

                            <!-- EDITAR -->
                            <button
                                onclick='editarLibro(${JSON.stringify(book)})'
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-xl shadow-lg transition-all duration-300">

                                ✏️

                            </button>

                            <!-- ELIMINAR -->
                            <button
                                onclick='eliminarLibro(${book.id})'
                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl shadow-lg transition-all duration-300">

                                🗑️

                            </button>

                        </td>

                    </tr>

                `;
            });

        } else {

            booksTableBody.innerHTML = `

                <tr>

                    <td colspan="6"
                        class="text-center p-10 text-gray-500 text-2xl">

                        📚 No hay libros registrados

                    </td>

                </tr>

            `;
        }

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// EDITAR LIBRO
// ======================================================

function editarLibro(book) {

    console.log(book);

    // MOSTRAR MODAL
    editModal.classList.remove(
        "hidden"
    );

    // DATOS
    document.getElementById(
        "edit_book_id"
    ).value =
        book.id;

    document.getElementById(
        "edit_title"
    ).value =
        book.title;

    document.getElementById(
        "edit_author"
    ).value =
        book.author;

    document.getElementById(
        "edit_edit"
    ).value =
        book.edit;

    document.getElementById(
        "edit_isbn"
    ).value =
        book.isbn;

    document.getElementById(
        "edit_codigo"
    ).value =
        book.codigo;

    document.getElementById(
        "edit_nums"
    ).value =
        book.nums;
}

// ======================================================
// CERRAR MODAL
// ======================================================

function cerrarModal() {

    editModal.classList.add(
        "hidden"
    );
}

// ======================================================
// GUARDAR CAMBIOS
// ======================================================

editForm.addEventListener(
    "submit",
    async function(e) {

        e.preventDefault();

        const formData =
            new FormData(editForm);

        formData.append(
            "accion",
            "editar"
        );

        try {

            const response =
                await fetch(
                    "../Controlador/gestion_libros_controller.php",
                    {
                        method: "POST",
                        body: formData
                    }
                );

            const data =
                await response.json();

            console.log(data);

            if (

                data.success

            ) {

                alert(
                    "✅ Libro actualizado"
                );

                cerrarModal();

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
);

// ======================================================
// ELIMINAR LIBRO
// ======================================================

async function eliminarLibro(id) {

    const confirmar =
        confirm(
            "¿Eliminar libro?"
        );

    if (!confirmar) return;

    const formData =
        new FormData();

    formData.append(
        "accion",
        "eliminar"
    );

    formData.append(
        "id",
        id
    );

    try {

        const response =
            await fetch(
                "../Controlador/gestion_libros_controller.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const data =
            await response.json();

        console.log(data);

        if (

            data.success

        ) {

            alert(
                "🗑️ Libro eliminado"
            );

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

    cargarLibros();
};