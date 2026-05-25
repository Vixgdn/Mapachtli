// ------------------------------------------------
// MENSAJE EXITO
// ------------------------------------------------
const parametros =
    new URLSearchParams(
        window.location.search
    );

const success =
    parametros.get('success');

const error =
    parametros.get('error');

// ------------------------------------------------
// EXITO
// ------------------------------------------------
if (success) {

    document
    .getElementById(
        'successMessage'
    )
    .classList
    .remove(
        'hidden'
    );
}

// ------------------------------------------------
// ERROR
// ------------------------------------------------
if (error) {

    const errorBox =
        document.getElementById(
            'errorMessage'
        );

    errorBox.classList.remove(
        'hidden'
    );

    errorBox.innerHTML =
        decodeURIComponent(error);
}

// ------------------------------------------------
// TABLA
// ------------------------------------------------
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

            <tr class="border-b hover:bg-blue-50 transition duration-200">

                <td class="py-4 px-6 font-semibold">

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

                <td class="py-4 px-6 text-center">

                    <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold">

                        ACTIVO

                    </span>

                </td>

            </tr>

        `;
    });

})

.catch(error => {

    console.log(error);

});