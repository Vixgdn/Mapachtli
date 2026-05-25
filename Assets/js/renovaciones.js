// ------------------------------------------------
// ELEMENTOS
// ------------------------------------------------
const userLoansTable =
    document.getElementById(
        'userLoansTable'
    );

const userSearchInput =
    document.getElementById(
        'userSearch'
    );

const voiceBtn =
    document.getElementById(
        'voiceCommandToggle'
    );

// ------------------------------------------------
// ENTER BUSQUEDA
// ------------------------------------------------
userSearchInput.addEventListener(
    'keypress',
    function(e) {

        if (e.key === 'Enter') {

            searchUser();
        }
    }
);

// ------------------------------------------------
// STATUS
// ------------------------------------------------
function showStatus(
    message,
    type
) {

    const container =
        document.getElementById(
            'statusContainer'
        );

    const icon =
        document.getElementById(
            'statusIcon'
        );

    const title =
        document.getElementById(
            'statusTitle'
        );

    const text =
        document.getElementById(
            'statusText'
        );

    container.className =
        'hidden mb-6 p-4 rounded-xl border flex items-start gap-3 transition-all duration-300';

    let classes = '';

    let iconPath = '';

    // Success
    if (type === 'success') {

        classes =
            'bg-green-50 border-green-200 text-green-800';

        iconPath =
            `
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
            </path>
            `;

        title.textContent =
            'Actualización Exitosa';

    // Error
    } else if (type === 'error') {

        classes =
            'bg-red-50 border-red-200 text-red-800';

        iconPath =
            `
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
            </path>
            `;

        title.textContent =
            'Error';

    // Info
    } else {

        classes =
            'bg-blue-50 border-blue-200 text-blue-800';

        iconPath =
            `
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01">
            </path>
            `;

        title.textContent =
            'Procesando';
    }

    container.classList.add(
        ...classes.split(' ')
    );

    container.classList.remove(
        'hidden'
    );

    icon.innerHTML =
        iconPath;

    text.textContent =
        message;

    // Ocultar
    if (type !== 'info') {

        setTimeout(() => {

            container.classList.add(
                'hidden'
            );

        }, 5000);
    }
}

// ------------------------------------------------
// BUSCAR USUARIO
// ------------------------------------------------
function searchUser() {

    const query =
        userSearchInput.value.trim();

    // Validar
    if (query.length <= 0) {

        showStatus(
            'Ingrese nombre o ID.',
            'error'
        );

        return;
    }

    // Loading
    userLoansTable.innerHTML =
        `
        <div class="text-center py-8">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-cyan-600 mx-auto"></div>

            <p class="mt-2 text-slate-500">
                Cargando préstamos...
            </p>
        </div>
        `;

    // Fetch
    fetch(
        `?search_query=${encodeURIComponent(query)}`
    )
    .then(res => res.text())
    .then(html => {

        userLoansTable.innerHTML =
            html;

    })
    .catch(() => {

        showStatus(
            'Error conexión.',
            'error'
        );

        userLoansTable.innerHTML =
            '';
    });
}

// ------------------------------------------------
// ACTUALIZAR FECHA
// ------------------------------------------------
function handleUpdate(
    e,
    prestamoId
) {

    e.preventDefault();

    const form =
        e.currentTarget;

    const nuevaFecha =
        form.querySelector(
            'input[name="nueva_fecha"]'
        ).value;

    // Validar
    if (!nuevaFecha) {

        showStatus(
            'Seleccione fecha válida.',
            'error'
        );

        return;
    }

    showStatus(
        'Guardando...',
        'info'
    );

    // Fetch
    fetch(
        '',
        {
            method: 'POST',

            headers: {
                'Content-Type':
                    'application/x-www-form-urlencoded'
            },

            body:
                `update_fecha_devolucion=${encodeURIComponent(prestamoId)}&nueva_fecha=${encodeURIComponent(nuevaFecha)}`
        }
    )
    .then(res => res.json())
    .then(data => {

        const type =
            data.success
            ? 'success'
            : 'error';

        showStatus(
            data.message,
            type
        );

        // Recargar
        if (data.success) {

            setTimeout(() => {

                searchUser();

            }, 500);
        }
    })
    .catch(() => {

        showStatus(
            'Error servidor.',
            'error'
        );
    });
}

// ------------------------------------------------
// VOZ
// ------------------------------------------------
let voiceActive = false;

let recognition;

// Toggle voz
function toggleVoiceCommand() {

    // Navegador
    if (
        !('webkitSpeechRecognition'
        in window)
    ) {

        alert(
            "No compatible con voz."
        );

        return;
    }

    // Activar
    if (!voiceActive) {

        recognition =
            new webkitSpeechRecognition();

        recognition.lang =
            'es-ES';

        recognition.start();

        voiceActive = true;

        voiceBtn.classList.add(
            'recording'
        );

        voiceBtn.classList.remove(
            'bg-white'
        );

        voiceBtn.classList.add(
            'text-white'
        );

        // Resultado
        recognition.onresult =
            (e) => {

                const txt =
                    e.results[0][0]
                    .transcript
                    .toLowerCase();

                processVoice(txt);
            };

        // Reiniciar
        recognition.onend =
            () => {

                if (voiceActive) {

                    recognition.start();
                }
            };

    // Desactivar
    } else {

        voiceActive = false;

        recognition.stop();

        voiceBtn.classList.remove(
            'recording'
        );

        voiceBtn.classList.add(
            'bg-white'
        );

        voiceBtn.classList.remove(
            'text-white'
        );
    }
}

// ------------------------------------------------
// PROCESAR VOZ
// ------------------------------------------------
function processVoice(txt) {

    // Menú
    if (
        txt.includes('regresar') ||
        txt.includes('menú')
    ) {

        window.location.href =
            'menu.php';

        return;
    }

    // Buscar
    if (txt.includes('buscar')) {

        const term =
            txt.replace(
                'buscar',
                ''
            ).trim();

        userSearchInput.value =
            term;

        searchUser();
    }
}