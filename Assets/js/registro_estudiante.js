// Referencias DOM
const fields = {

    nc: document.getElementById('nc'),

    curp: document.getElementById('curp'),

    nombre: document.getElementById('nombre'),

    carrera: document.getElementById('carrera'),

    fotoDisplay: document.getElementById('foto_alumno'),

    fotoUpload: document.getElementById('foto_upload'),

    tel: document.getElementById('telefono'),

    email: document.getElementById('correo'),

    placeholder: document.getElementById('foto_placeholder')
};

const form = document.getElementById('form-data');

// Estado visual
const statusContainer =
    document.getElementById('status-container');

const statusTitle =
    document.getElementById('status-title');

const statusMessage =
    document.getElementById('status-message');

const statusIcon =
    document.getElementById('status-icon');

const EMAIL_DOMAIN =
    '@milpaalta.tecnm.mx';

// Mostrar alertas
function updateStatus(message, type) {

    statusContainer.classList.remove(
        'hidden',
        'bg-green-100',
        'border-green-300',
        'text-green-800',
        'bg-red-100',
        'border-red-300',
        'text-red-800',
        'bg-blue-100',
        'border-blue-300',
        'text-blue-800'
    );

    let classes = [];
    let iconPath = '';
    let title = '';

    // SUCCESS
    if (type === 'success') {

        classes = [
            'bg-green-100',
            'border-green-300',
            'text-green-800'
        ];

        iconPath =
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>';

        title = 'Éxito';

    // ERROR
    } else if (type === 'error') {

        classes = [
            'bg-red-100',
            'border-red-300',
            'text-red-800'
        ];

        iconPath =
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>';

        title = 'Error';

    // INFO
    } else {

        classes = [
            'bg-blue-100',
            'border-blue-300',
            'text-blue-800'
        ];

        iconPath =
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01"></path>';

        title = 'Información';
    }

    statusContainer.classList.add(...classes);

    statusIcon.innerHTML = iconPath;

    statusTitle.textContent = title;

    statusMessage.textContent = message;

    statusContainer.classList.remove('hidden');
}

// Preview foto
fields.fotoUpload.addEventListener('change', (e) => {

    const file = e.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = (event) => {

            fields.fotoDisplay.src =
                event.target.result;

            fields.fotoDisplay.classList.remove('hidden');

            fields.placeholder.classList.add('hidden');

            updateStatus(
                `📸 Foto cargada: ${file.name}`,
                'info'
            );
        };

        reader.readAsDataURL(file);
    }
});

// Buscar escaneo automático
setInterval(async () => {

    if (fields.nc.value !== '') return;

    try {

        const res = await fetch(
            'api.php?action=get_scan_data',
            {
                cache: 'no-store'
            }
        );

        const data = await res.json();

        if (data && data.numero_control) {

            const controlNumber =
                data.numero_control || '';

            fields.nc.value =
                controlNumber;

            fields.nombre.value =
                data.nombre || '';

            fields.curp.value =
                data.curp || '';

            fields.carrera.value =
                data.carrera || '';

            fields.email.value =
                'l' +
                controlNumber.toLowerCase() +
                EMAIL_DOMAIN;

            updateStatus(
                '✅ Datos recibidos correctamente',
                'success'
            );

            fields.tel.focus();
        }

    } catch (e) {

        console.error(e);
    }

}, 3000);

// Guardar formulario
form.addEventListener('submit', async (e) => {

    e.preventDefault();

    if (fields.nc.value === '') {

        updateStatus(
            'Escanee primero la credencial',
            'error'
        );

        return;
    }

    const fotoFile =
        fields.fotoUpload.files[0];

    if (!fotoFile) {

        updateStatus(
            'Debe seleccionar una fotografía',
            'error'
        );

        return;
    }

    updateStatus(
        'Guardando registro...',
        'info'
    );

    const formData = new FormData(form);

    formData.append(
        'action',
        'save_data_and_photo'
    );

    formData.append(
        'foto_archivo',
        fotoFile
    );

    try {

        const res = await fetch(
            'api.php',
            {
                method: 'POST',
                body: formData
            }
        );

        const result = await res.json();

        if (result.status === 'success') {

            updateStatus(
                result.message,
                'success'
            );

            // Reset
            setTimeout(() => {

                form.reset();

                fields.nc.value = '';

                fields.nombre.value = '';

                fields.curp.value = '';

                fields.carrera.value = '';

                fields.email.value = '';

                fields.fotoDisplay.src = "";

                fields.fotoDisplay.classList.add('hidden');

                fields.placeholder.classList.remove('hidden');

                fields.fotoUpload.value = null;

                updateStatus(
                    'Esperando nuevo escaneo...',
                    'info'
                );

            }, 4000);

        } else {

            updateStatus(
                result.message,
                'error'
            );
        }

    } catch (error) {

        console.error(error);

        updateStatus(
            'Error de conexión',
            'error'
        );
    }
});