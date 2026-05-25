// ------------------------------------------------
// CARGAR ALMACEN
// ------------------------------------------------
function cargarAlmacen() {

    fetch('../Controlador/ObtenerAlmacenController.php')

    .then(response => response.json())

    .then(data => {

        // ------------------------------------------------
        // CONTADORES
        // ------------------------------------------------
        document.getElementById(
            'totalLibros'
        ).innerHTML =
            data.total;

        document.getElementById(
            'librosDisponibles'
        ).innerHTML =
            data.disponibles;

        document.getElementById(
            'librosPrestamo'
        ).innerHTML =
            data.prestamo;

        document.getElementById(
            'librosReportados'
        ).innerHTML =
            data.reportados;

        // ------------------------------------------------
        // TABLA
        // ------------------------------------------------
        const tabla =
            document.getElementById(
                'tablaLibros'
            );

        tabla.innerHTML = '';

        // ------------------------------------------------
        // RECORRER LIBROS
        // ------------------------------------------------
        data.libros.forEach(libro => {

            tabla.innerHTML += `

                <tr class="border-b hover:bg-blue-50 transition">

                    <!-- ID -->
                    <td class="py-4 px-6">

                        ${libro.id}

                    </td>

                    <!-- TITULO -->
                    <td class="py-4 px-6 font-semibold">

                        ${libro.title}

                    </td>

                    <!-- AUTOR -->
                    <td class="py-4 px-6">

                        ${libro.author}

                    </td>

                    <!-- CATEGORIA -->
                    <td class="py-4 px-6">

                        ${libro.categoria}

                    </td>

                    <!-- ESTADO -->
                    <td class="py-4 px-6">

                        ${
                            libro.estado === 'disponible'

                            ?

                            `<span class="bg-green-100 text-green-700 px-4 py-1 rounded-full font-bold">

                                Disponible

                            </span>`

                            :

                            `<span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full font-bold">

                                Préstamo

                            </span>`
                        }

                    </td>

                    <!-- REPORTE -->
                    <td class="py-4 px-6">

                        ${
                            libro.reporte === 'si'

                            ?

                            `<span class="bg-red-100 text-red-700 px-4 py-1 rounded-full font-bold">

                                Reportado

                            </span>`

                            :

                            `<span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full font-bold">

                                Sin Reporte

                            </span>`
                        }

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
// INIT
// ------------------------------------------------
cargarAlmacen();