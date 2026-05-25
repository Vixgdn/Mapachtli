// ------------------------------------------------
// TABLA
// ------------------------------------------------
function cargarBibliotecarios() {

    fetch('../Controlador/ObtenerBibliotecariosController.php')

    .then(response => response.json())

    .then(data => {

        const tabla =
            document.getElementById(
                'tablaBibliotecarios'
            );

        tabla.innerHTML = '';

        data.forEach(usuario => {

            tabla.innerHTML += `

                <tr class="border-b hover:bg-blue-50 transition">

                    <td class="py-4 px-6">

                        ${usuario.id}

                    </td>

                    <td class="py-4 px-6">

                        ${usuario.nombre_completo}

                    </td>

                    <td class="py-4 px-6">

                        ${usuario.usuario}

                    </td>

                    <td class="py-4 px-6">

                        ${usuario.email}

                    </td>

                    <td class="py-4 px-6">

                        ${usuario.telefono}

                    </td>

                    <td class="py-4 px-6 flex gap-3 justify-center">

                        <!-- EDITAR -->
                        <button
                            onclick="abrirModal(
                                '${usuario.id}',
                                '${usuario.nombre_completo}',
                                '${usuario.usuario}',
                                '${usuario.email}',
                                '${usuario.telefono}'
                            )"
                            class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-4 py-2 rounded-xl font-semibold">

                            ✏️ Editar

                        </button>

                        <!-- ELIMINAR -->
                        <button
                            onclick="eliminarBibliotecario('${usuario.id}')"
                            class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl font-semibold">

                            🗑 Eliminar

                        </button>

                    </td>

                </tr>

            `;
        });

    });

}

// ------------------------------------------------
// ABRIR MODAL
// ------------------------------------------------
function abrirModal(id, nombre, usuario, email, telefono) {

    document.getElementById(
        'modalEditar'
    ).classList.remove(
        'hidden'
    );

    document.getElementById(
        'edit_id'
    ).value = id;

    document.getElementById(
        'edit_nombre'
    ).value = nombre;

    document.getElementById(
        'edit_usuario'
    ).value = usuario;

    document.getElementById(
        'edit_email'
    ).value = email;

    document.getElementById(
        'edit_telefono'
    ).value = telefono;
}

// ------------------------------------------------
// CERRAR MODAL
// ------------------------------------------------
function cerrarModal() {

    document.getElementById(
        'modalEditar'
    ).classList.add(
        'hidden'
    );
}

// ------------------------------------------------
// EDITAR
// ------------------------------------------------
document
.getElementById('formEditar')
.addEventListener(
    'submit',
    function(e) {

        e.preventDefault();

        fetch('../Controlador/EditarBibliotecarioController.php', {

            method: 'POST',

            headers: {

                'Content-Type':
                    'application/json'
            },

            body: JSON.stringify({

                id:
                    document.getElementById('edit_id').value,

                nombre_completo:
                    document.getElementById('edit_nombre').value,

                usuario:
                    document.getElementById('edit_usuario').value,

                email:
                    document.getElementById('edit_email').value,

                telefono:
                    document.getElementById('edit_telefono').value

            })

        })

        .then(response => response.json())

        .then(data => {

            mostrarMensaje(
                data.mensaje,
                'success'
            );

            cerrarModal();

            cargarBibliotecarios();

        });

    }
);

// ------------------------------------------------
// ELIMINAR
// ------------------------------------------------
function eliminarBibliotecario(id) {

    if (

        confirm(
            '¿Eliminar bibliotecario?'
        )

    ) {

        fetch('../Controlador/EliminarBibliotecarioController.php', {

            method: 'POST',

            headers: {

                'Content-Type':
                    'application/json'
            },

            body: JSON.stringify({

                id: id
            })

        })

        .then(response => response.json())

        .then(data => {

            mostrarMensaje(
                data.mensaje,
                'delete'
            );

            cargarBibliotecarios();

        });

    }
}

// ------------------------------------------------
// MENSAJE
// ------------------------------------------------
function mostrarMensaje(texto, tipo) {

    const mensaje =
        document.getElementById(
            'mensaje'
        );

    mensaje.classList.remove(
        'hidden'
    );

    mensaje.innerHTML = texto;

    if (tipo === 'success') {

        mensaje.className =
            'mb-6 p-4 rounded-2xl text-center font-semibold bg-green-100 text-green-700';

    } else {

        mensaje.className =
            'mb-6 p-4 rounded-2xl text-center font-semibold bg-red-100 text-red-700';
    }

    setTimeout(() => {

        mensaje.classList.add(
            'hidden'
        );

    }, 3000);
}

// ------------------------------------------------
// INIT
// ------------------------------------------------
cargarBibliotecarios();