// ======================================================
// MAPACHTLI ERP PRO
// ======================================================

// ======================================================
// VARIABLES
// ======================================================

let chartMovimientos;
let chartTopLibros;

// ======================================================
// INIT
// ======================================================

window.onload = async () => {

    iniciarReloj();

    await cargarDashboard();

    await cargarActividadTiempoReal();

    await cargarGraficaMovimientos();

    await cargarGraficaTopLibros();

    // ==================================================
    // AUTO REFRESH
    // ==================================================

    setInterval(async () => {

        await cargarDashboard();

        await cargarActividadTiempoReal();

    }, 5000);

    console.log(
        "✅ MAPACHTLI ERP PRO"
    );
};

// ======================================================
// RELOJ
// ======================================================

function iniciarReloj() {

    setInterval(() => {

        const ahora =
            new Date();

        const hora =
            ahora.toLocaleTimeString();

        const reloj =
            document.getElementById(
                "relojSistema"
            );

        if (reloj) {

            reloj.innerHTML =
                hora;
        }

    }, 1000);
}

// ======================================================
// DASHBOARD
// ======================================================

async function cargarDashboard() {

    try {

        const response =
            await fetch(
                "../Controlador/dashboard_controller.php"
            );

        const data =
            await response.json();

        if (!data.success) return;

        document.getElementById(
            "totalLibros"
        ).innerHTML =
            data.libros;

        document.getElementById(
            "totalUsuarios"
        ).innerHTML =
            data.usuarios;

        document.getElementById(
            "totalPrestamos"
        ).innerHTML =
            data.prestamos;

        document.getElementById(
            "totalReservas"
        ).innerHTML =
            data.reservas;

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// ACTIVIDAD TIEMPO REAL
// ======================================================

async function cargarActividadTiempoReal() {

    try {

        const response =
            await fetch(
                "../Controlador/actividad_controller.php"
            );

        const data =
            await response.json();

        const tbody =
            document.getElementById(
                "actividadTiempoReal"
            );

        if (!tbody) return;

        tbody.innerHTML = "";

        data.actividad.forEach(item => {

            tbody.innerHTML += `

                <tr class="hover:bg-slate-50 transition-all duration-300">

                    <td class="p-5 font-semibold text-slate-700">

                        👤 ${item.usuario}

                    </td>

                    <td class="p-5 text-slate-600">

                        ${item.accion}

                    </td>

                    <td class="p-5 text-slate-500">

                        ${item.hora}

                    </td>

                    <td class="p-5">

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-2xl text-sm font-bold">

                            Completado

                        </span>

                    </td>

                </tr>

            `;
        });

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// GRAFICA MOVIMIENTOS
// ======================================================

async function cargarGraficaMovimientos() {

    try {

        const response =
            await fetch(
                "../Controlador/grafica_movimientos_controller.php"
            );

        const data =
            await response.json();

        const ctx =
            document.getElementById(
                "graficaMovimientos"
            );

        if (!ctx) return;

        if (chartMovimientos) {

            chartMovimientos.destroy();
        }

        chartMovimientos =
            new Chart(ctx, {

                type: "line",

                data: {

                    labels:
                        data.labels,

                    datasets: [

                        {

                            label:
                                "Movimientos",

                            data:
                                data.valores,

                            borderWidth: 4,

                            fill: true,

                            tension: 0.4

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            labels: {

                                font: {

                                    size: 16,

                                    weight: "bold"

                                }
                            }
                        }
                    },

                    scales: {

                        y: {

                            beginAtZero: true
                        }
                    }
                }
            });

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// GRAFICA TOP LIBROS
// ======================================================

async function cargarGraficaTopLibros() {

    try {

        const response =
            await fetch(
                "../Controlador/top_libros_controller.php"
            );

        const data =
            await response.json();

        const ctx =
            document.getElementById(
                "graficaTopLibros"
            );

        if (!ctx) return;

        if (chartTopLibros) {

            chartTopLibros.destroy();
        }

        chartTopLibros =
            new Chart(ctx, {

                type: "bar",

                data: {

                    labels:
                        data.labels,

                    datasets: [

                        {

                            label:
                                "Préstamos",

                            data:
                                data.valores,

                            borderWidth: 2

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            labels: {

                                font: {

                                    size: 16,

                                    weight: "bold"

                                }
                            }
                        }
                    },

                    scales: {

                        y: {

                            beginAtZero: true
                        }
                    }
                }
            });

    } catch(error) {

        console.error(error);
    }
}

// ======================================================
// DESCARGAR PDF
// ======================================================

async function descargarPDF() {

    const {
        jsPDF
    } = window.jspdf;

    const pdf =
        new jsPDF(
            "p",
            "mm",
            "a4"
        );

    const dashboard =
        document.getElementById(
            "dashboardPDF"
        );

    if (!dashboard) return;

    mostrarToast(
        "Generando PDF..."
    );

    const canvas =
        await html2canvas(
            dashboard,
            {

                scale: 2
            }
        );

    const imgData =
        canvas.toDataURL(
            "image/png"
        );

    const imgWidth =
        210;

    const pageHeight =
        295;

    const imgHeight =
        canvas.height *
        imgWidth /
        canvas.width;

    let heightLeft =
        imgHeight;

    let position =
        0;

    pdf.addImage(
        imgData,
        "PNG",
        0,
        position,
        imgWidth,
        imgHeight
    );

    heightLeft -=
        pageHeight;

    while (

        heightLeft >= 0

    ) {

        position =
            heightLeft -
            imgHeight;

        pdf.addPage();

        pdf.addImage(
            imgData,
            "PNG",
            0,
            position,
            imgWidth,
            imgHeight
        );

        heightLeft -=
            pageHeight;
    }

    pdf.save(
        "MAPACHTLI_ERP.pdf"
    );

    mostrarToast(
        "PDF descargado correctamente"
    );
}

// ======================================================
// EXPORTAR TABLA
// ======================================================

function exportarTabla() {

    const tabla =
        document.getElementById(
            "tablaActividad"
        );

    let csv = [];

    for (

        let row of tabla.rows

    ) {

        let cols = [];

        for (

            let cell of row.cells

        ) {

            cols.push(
                `"${cell.innerText}"`
            );
        }

        csv.push(
            cols.join(",")
        );
    }

    const csvFile =
        new Blob(
            [csv.join("\n")],
            {

                type:
                    "text/csv"
            }
        );

    const downloadLink =
        document.createElement(
            "a"
        );

    downloadLink.download =
        "actividad_mapachtli.csv";

    downloadLink.href =
        window.URL.createObjectURL(
            csvFile
        );

    downloadLink.style.display =
        "none";

    document.body.appendChild(
        downloadLink
    );

    downloadLink.click();

    mostrarToast(
        "Tabla exportada correctamente"
    );
}

// ======================================================
// DESCARGAR GRAFICA
// ======================================================

function descargarGrafica(idCanvas) {

    const canvas =
        document.getElementById(
            idCanvas
        );

    if (!canvas) return;

    const link =
        document.createElement(
            "a"
        );

    link.download =
        `${idCanvas}.png`;

    link.href =
        canvas.toDataURL(
            "image/png"
        );

    link.click();

    mostrarToast(
        "Gráfica descargada"
    );
}

// ======================================================
// TOAST
// ======================================================

function mostrarToast(mensaje) {

    const container =
        document.getElementById(
            "toastContainer"
        );

    if (!container) return;

    const toast =
        document.createElement(
            "div"
        );

    toast.className =
        "bg-white shadow-2xl border-l-8 border-indigo-600 p-5 rounded-3xl animate-bounce";

    toast.innerHTML = `

        <div class="flex items-center gap-4">

            <div class="text-4xl">

                🤖

            </div>

            <div>

                <h4 class="font-bold text-slate-700 text-lg">

                    MAPACHTLI IA

                </h4>

                <p class="text-slate-500">

                    ${mensaje}

                </p>

            </div>

        </div>

    `;

    container.appendChild(
        toast
    );

    setTimeout(() => {

        toast.remove();

    }, 4000);
}

// ======================================================
// CHAT
// ======================================================

function toggleChat() {

    document
        .getElementById(
            "chatContainer"
        )
        ?.classList
        .toggle("hidden");
}

// ======================================================
// SONIDO
// ======================================================

function reproducirSonido() {

    const audio =
        document.getElementById(
            "notificationSound"
        );

    if (audio) {

        audio.play();
    }
}

// ======================================================
// CERRAR SESION
// ======================================================

//function cerrarSesion() {

  //  const confirmar =
    //    confirm(
      //      "¿Cerrar sesión?"
        //);

//    if (!confirmar) return;

  //  window.location.href =
    //    "../Controlador/cerrar_sesion.php";
//}

// ======================================================
// EVITAR CACHE
// ======================================================

window.history.pushState(
    null,
    null,
    window.location.href
);

window.onpopstate = function() {

    window.history.go(1);
};