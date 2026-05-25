// ------------------------------------------------
// CARGAR USUARIOS
// ------------------------------------------------
function cargarUsuarios() {

    fetch('../Controlador/ObtenerUsuariosController.php')

    .then(response => response.json())

    .then(data => {

        const tabla =
            document.getElementById(
                'tablaUsuarios'
            );

        tabla.innerHTML = '';

        // ------------------------------------------------
        // RECORRER
        // ------------------------------------------------
        data.forEach(usuario => {

            tabla.innerHTML += `

                <tr class="border-b hover:bg-blue-50 transition">

                    <!-- ID -->
                    <td class="py-4 px-6">

                        ${usuario.id}

                    </td>

                    <!-- NOMBRE -->
                    <td class="py-4 px-6 font-semibold">

                        ${usuario.nombre_completo}

                    </td>

                    <!-- USUARIO -->
                    <td class="py-4 px-6">

                        ${usuario.usuario}

                    </td>

                    <!-- EMAIL -->
                    <td class="py-4 px-6">

                        ${usuario.email}

                    </td>

                    <!-- TELEFONO -->
                    <td class="py-4 px-6">

                        ${usuario.telefono}

                    </td>

                    <!-- ROL -->
                    <td class="py-4 px-6">

                        <span class="
                            px-4 py-1 rounded-full text-sm font-bold

                            ${usuario.rol === 'admin'
                                ? 'bg-red-100 text-red-700'
                                : usuario.rol === 'bibliotecario'
                                ? 'bg-blue-100 text-blue-700'
                                : 'bg-green-100 text-green-700'}
                        ">

                            ${usuario.rol}

                        </span>

                    </td>

                    <!-- ACCIONES -->
                    <td class="py-4 px-6 flex gap-3 justify-center">

                        <!-- EDITAR -->
                        <button
                            onclick="abrirModal(
                                '${usuario.id}',
                                '${usuario.nombre_completo}',
                                '${usuario.usuario}',
                                '${usuario.email}',
                                '${usuario.telefono}',
                                '${usuario.rol}'
                            )"
                            class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-4 py-2 rounded-xl font-semibold transition">

                            ✏️ Editar

                        </button>

                        <!-- ELIMINAR -->
                        <button
                            onclick="eliminarUsuario('${usuario.id}')"
                            class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl font-semibold transition">

                            🗑 Eliminar

                        </button>

                    </td>

                </tr>

            `;
        });

    })

    .catch(error => {

        console.log(
            'Error:',
            error
        );
    });
}

// ------------------------------------------------
// ABRIR MODAL
// ------------------------------------------------
function abrirModal(
    id,
    nombre,
    usuario,
    email,
    telefono,
    rol
) {

    // MOSTRAR
    document
    .getElementById(
        'modalEditar'
    )
    .classList
    .remove(
        'hidden'
    );

    // DATOS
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

    document.getElementById(
        'edit_rol'
    ).value = rol;
}

// ------------------------------------------------
// CERRAR MODAL
// ------------------------------------------------
function cerrarModal() {

    document
    .getElementById(
        'modalEditar'
    )
    .classList
    .add(
        'hidden'
    );
}

// ------------------------------------------------
// EDITAR USUARIO
// ------------------------------------------------
document
.getElementById(
    'formEditar'
)
.addEventListener(
    'submit',

    function(e) {

        e.preventDefault();

        fetch('../Controlador/EditarUsuariosController.php', {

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
                    document.getElementById('edit_telefono').value,

                rol:
                    document.getElementById('edit_rol').value

            })

        })

        .then(response => response.json())

        .then(data => {

            mostrarMensaje(
                data.mensaje,
                'success'
            );

            cerrarModal();

            cargarUsuarios();

        })

        .catch(error => {

            console.log(error);

        });

    }
);

// ------------------------------------------------
// ELIMINAR
// ------------------------------------------------
function eliminarUsuario(id) {

    if (

        confirm(
            '¿Eliminar usuario?'
        )

    ) {

        fetch('../Controlador/EliminarUsuarioController.php', {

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

            cargarUsuarios();

        })

        .catch(error => {

            console.log(error);

        });
    }
}

// ------------------------------------------------
// MENSAJES
// ------------------------------------------------
function mostrarMensaje(
    texto,
    tipo
) {

    const mensaje =
        document.getElementById(
            'mensaje'
        );

    mensaje.classList.remove(
        'hidden'
    );

    mensaje.innerHTML = texto;

    // SUCCESS
    if (tipo === 'success') {

        mensaje.className =
            'mb-6 p-4 rounded-2xl text-center font-semibold shadow-lg bg-green-100 text-green-700';

    }

    // DELETE
    else {

        mensaje.className =
            'mb-6 p-4 rounded-2xl text-center font-semibold shadow-lg bg-red-100 text-red-700';
    }

    // OCULTAR
    setTimeout(() => {

        mensaje.classList.add(
            'hidden'
        );

    }, 3000);
}

// ------------------------------------------------
// INICIAR
// ------------------------------------------------
cargarUsuarios();