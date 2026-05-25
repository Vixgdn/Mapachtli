// ------------------------------------------------
// GLOBALES
// ------------------------------------------------
let graficaBarra;
let graficaCircular;

// ------------------------------------------------
// CARGAR PRESTAMOS
// ------------------------------------------------
function cargarPrestamos() {

    fetch('../Controlador/ObtenerPrestamosController.php')

    .then(response => response.json())

    .then(data => {

        console.log(data);

        // ERROR
        if (data.error) {

            alert(data.error);

            return;
        }

        // ------------------------------------------------
        // ESTADISTICAS
        // ------------------------------------------------
        document.getElementById(
            'totalPrestamos'
        ).innerHTML =
            data.totalPrestamos;

        document.getElementById(
            'prestamosActivos'
        ).innerHTML =
            data.prestamosActivos;

        document.getElementById(
            'prestamosVencidos'
        ).innerHTML =
            data.prestamosVencidos;

        document.getElementById(
            'prestamosDevueltos'
        ).innerHTML =
            data.prestamosDevueltos;

        // ------------------------------------------------
        // MULTAS
        // ------------------------------------------------
        let totalMultas = 0;

        data.prestamos.forEach(prestamo => {

            totalMultas +=
                parseFloat(
                    prestamo.multa
                );
        });

        document.getElementById(
            'totalMultas'
        ).innerHTML =
            '$' + totalMultas.toFixed(2);

        // ------------------------------------------------
        // TABLA
        // ------------------------------------------------
        const tabla =
            document.getElementById(
                'tablaPrestamos'
            );

        tabla.innerHTML = '';

        data.prestamos.forEach(prestamo => {

            tabla.innerHTML += `

                <tr class="border-b hover:bg-indigo-50 transition-all duration-300">

                    <td class="py-4 px-6 font-semibold">

                        ${prestamo.usuario}

                    </td>

                    <td class="py-4 px-6">

                        ${prestamo.libro}

                    </td>

                    <td class="py-4 px-6">

                        ${prestamo.fecha_prestamo}

                    </td>

                    <td class="py-4 px-6">

                        ${prestamo.fecha_devolucion}

                    </td>

                    <td class="py-4 px-6">

                        ${
                            prestamo.estado === 'prestado'

                            ?

                            `<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold">

                                Prestado

                            </span>`

                            :

                            prestamo.estado === 'retrasado'

                            ?

                            `<span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-bold">

                                Retrasado

                            </span>`

                            :

                            `<span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full font-bold">

                                Devuelto

                            </span>`
                        }

                    </td>

                    <td class="py-4 px-6 font-bold text-orange-500">

                        $${prestamo.multa}

                    </td>

                </tr>

            `;
        });

        // ------------------------------------------------
        // GRAFICA BARRAS
        // ------------------------------------------------
        const libros =
            Object.keys(data.grafica);

        const cantidades =
            Object.values(data.grafica);

        const ctxBarra =
            document.getElementById(
                'graficaLibros'
            );

        if (graficaBarra) {

            graficaBarra.destroy();
        }

        graficaBarra =
            new Chart(ctxBarra, {

                type: 'bar',

                data: {

                    labels: libros,

                    datasets: [{

                        label:
                            'Libros más prestados',

                        data:
                            cantidades,

                        backgroundColor: [

                            '#4F46E5',
                            '#06B6D4',
                            '#10B981',
                            '#F59E0B',
                            '#EF4444',
                            '#8B5CF6'
                        ],

                        borderRadius: 12
                    }]
                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false
                }
            });

        // ------------------------------------------------
        // GRAFICA CIRCULAR
        // ------------------------------------------------
        const ctxCircular =
            document.getElementById(
                'graficaEstados'
            );

        if (graficaCircular) {

            graficaCircular.destroy();
        }

        graficaCircular =
            new Chart(ctxCircular, {

                type: 'doughnut',

                data: {

                    labels: [

                        'Prestados',
                        'Retrasados',
                        'Devueltos'
                    ],

                    datasets: [{

                        data: [

                            data.prestamosActivos,
                            data.prestamosVencidos,
                            data.prestamosDevueltos
                        ],

                        backgroundColor: [

                            '#10B981',
                            '#EF4444',
                            '#3B82F6'
                        ]
                    }]
                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false
                }
            });

    })

    .catch(error => {

        console.log(error);

    });
}

// ------------------------------------------------
// EXCEL
// ------------------------------------------------
function exportarExcel() {

    const tabla =
        document.getElementById(
            'tablaExcel'
        );

    const workbook =
        XLSX.utils.table_to_book(
            tabla,
            {
                sheet:
                    "Prestamos"
            }
        );

    XLSX.writeFile(
        workbook,
        'Reporte_Prestamos.xlsx'
    );
}

// ------------------------------------------------
// PDF
// ------------------------------------------------
async function exportarPDF() {

    const { jsPDF } = window.jspdf;

    const pdf =
        new jsPDF(
            'p',
            'mm',
            'a4'
        );

    // ------------------------------------------------
    // TITULO
    // ------------------------------------------------
    pdf.setFontSize(22);

    pdf.text(
        'Reporte de Prestamos',
        60,
        20
    );

    // ------------------------------------------------
    // CAPTURAR PAGINA
    // ------------------------------------------------
    const contenido =
        document.body;

    const canvas =
        await html2canvas(
            contenido,
            {
                scale: 2
            }
        );

    const imgData =
        canvas.toDataURL(
            'image/png'
        );

    const imgWidth =
        190;

    const pageHeight =
        295;

    const imgHeight =
        canvas.height *
        imgWidth /
        canvas.width;

    let heightLeft =
        imgHeight;

    let position =
        30;

    // ------------------------------------------------
    // PAGINA 1
    // ------------------------------------------------
    pdf.addImage(
        imgData,
        'PNG',
        10,
        position,
        imgWidth,
        imgHeight
    );

    heightLeft -=
        pageHeight;

    // ------------------------------------------------
    // MULTIPAGINA
    // ------------------------------------------------
    while (heightLeft >= 0) {

        position =
            heightLeft -
            imgHeight;

        pdf.addPage();

        pdf.addImage(
            imgData,
            'PNG',
            10,
            position,
            imgWidth,
            imgHeight
        );

        heightLeft -=
            pageHeight;
    }

    // ------------------------------------------------
    // GUARDAR
    // ------------------------------------------------
    pdf.save(
        'Reporte_Prestamos.pdf'
    );
}

// ------------------------------------------------
// INIT
// ------------------------------------------------
cargarPrestamos();