// ------------------------------------------------
// CARGAR REPORTES
// ------------------------------------------------
function cargarReportes() {

    fetch('../Controlador/ObtenerReportesController.php')

    .then(response => response.json())

    .then(data => {

        // ------------------------------------------------
        // ESTADISTICAS
        // ------------------------------------------------
        document.getElementById(
            'totalReportes'
        ).innerHTML =
            data.totalReportes;

        document.getElementById(
            'librosReportados'
        ).innerHTML =
            data.librosReportados;

        document.getElementById(
            'usuariosReportes'
        ).innerHTML =
            data.usuariosReportes;

        // ------------------------------------------------
        // TABLA
        // ------------------------------------------------
        const tabla =
            document.getElementById(
                'tablaReportes'
            );

        tabla.innerHTML = '';

        // ------------------------------------------------
        // RECORRER
        // ------------------------------------------------
        data.reportes.forEach(reporte => {

            tabla.innerHTML += `

                <tr class="border-b hover:bg-red-50 transition">

                    <!-- ID -->
                    <td class="py-4 px-6">

                        ${reporte.id}

                    </td>

                    <!-- USUARIO -->
                    <td class="py-4 px-6 font-semibold">

                        ${reporte.usuario}

                    </td>

                    <!-- LIBRO -->
                    <td class="py-4 px-6">

                        ${reporte.libro}

                    </td>

                    <!-- REPORTE -->
                    <td class="py-4 px-6">

                        ${reporte.reporte}

                    </td>

                    <!-- MOTIVO -->
                    <td class="py-4 px-6">

                        ${reporte.motivo}

                    </td>

                    <!-- FECHA -->
                    <td class="py-4 px-6">

                        ${reporte.fecha}

                    </td>

                    <!-- ESTADO -->
                    <td class="py-4 px-6 text-center">

                        ${
                            reporte.estado === 'pendiente'

                            ?

                            `<span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full font-bold">

                                Pendiente

                            </span>`

                            :

                            `<span class="bg-green-100 text-green-700 px-4 py-1 rounded-full font-bold">

                                Resuelto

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
cargarReportes();