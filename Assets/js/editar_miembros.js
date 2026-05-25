const fotoUpload =
    document.getElementById('foto_upload');

const fotoDisplay =
    document.getElementById('foto_alumno');

const placeholder =
    document.getElementById('foto_placeholder');

const form =
    document.getElementById('form-data');

const statusContainer =
    document.getElementById('status-container');

const statusMessage =
    document.getElementById('status-message');

// Mostrar mensajes
function showMsg(msg, type) {

    statusContainer.className =
        `hidden mb-6 p-4 rounded-xl border flex items-center gap-3 ${
            type === 'success'
            ? 'bg-green-100 text-green-800 border-green-300'
            : 'bg-red-100 text-red-800 border-red-300'
        }`;

    statusMessage.textContent = msg;

    statusContainer.classList.remove('hidden');

    statusContainer.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
    });
}

// Preview imagen
if (fotoUpload) {

    fotoUpload.addEventListener(
        'change',
        (e) => {

            const file =
                e.target.files[0];

            if (file) {

                const reader =
                    new FileReader();

                reader.onload = (ev) => {

                    fotoDisplay.src =
                        ev.target.result;

                    fotoDisplay.classList.remove(
                        'hidden'
                    );

                    if (placeholder) {

                        placeholder.classList.add(
                            'hidden'
                        );
                    }
                }

                reader.readAsDataURL(file);
            }
        }
    );
}

// Guardar cambios
if (form) {

    form.addEventListener(
        'submit',
        async (e) => {

            e.preventDefault();

            showMsg(
                'Guardando cambios...',
                'success'
            );

            const formData =
                new FormData(form);

            formData.append(
                'action',
                'save_data_and_photo'
            );

            // Imagen
            if (fotoUpload.files[0]) {

                formData.append(
                    'foto_archivo',
                    fotoUpload.files[0]
                );
            }

            try {

                const res =
                    await fetch(
                        window.location.href,
                        {
                            method: 'POST',
                            body: formData
                        }
                    );

                const data =
                    await res.json();

                // Success
                if (
                    data.status === 'success'
                ) {

                    showMsg(
                        data.message,
                        'success'
                    );

                    setTimeout(() => {

                        window.location.reload();

                    }, 1500);

                } else {

                    showMsg(
                        data.message,
                        'error'
                    );
                }

            } catch (err) {

                console.error(err);

                showMsg(
                    'Error de conexión',
                    'error'
                );
            }
        }
    );
}