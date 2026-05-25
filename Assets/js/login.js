// ------------------------------------------------
// MOSTRAR ERROR
// ------------------------------------------------
function mostrarError(mensaje) {

    const errorBox =
        document.getElementById(
            'errorMessage'
        );

    // Mostrar contenedor
    errorBox.classList.remove(
        'hidden'
    );

    // Agregar mensaje
    errorBox.innerHTML =
        mensaje;
}

// ------------------------------------------------
// OCULTAR ERROR
// ------------------------------------------------
function ocultarError() {

    const errorBox =
        document.getElementById(
            'errorMessage'
        );

    errorBox.classList.add(
        'hidden'
    );

    errorBox.innerHTML = '';
}

// ------------------------------------------------
// LEER PARAMETROS URL
// ------------------------------------------------
function leerErroresURL() {

    const parametros =
        new URLSearchParams(
            window.location.search
        );

    const error =
        parametros.get('error');

    // Si existe error
    if (error) {

        mostrarError(
            decodeURIComponent(error)
        );

    } else {

        ocultarError();
    }
}

// ------------------------------------------------
// VALIDAR FORMULARIO
// ------------------------------------------------
function validarFormulario() {

    const usuario =
        document.querySelector(
            'input[name="usuario"]'
        ).value.trim();

    const password =
        document.querySelector(
            'input[name="password"]'
        ).value.trim();

    // Validar vacíos
    if (

        usuario === ''
        ||
        password === ''

    ) {

        mostrarError(
            'Completa todos los campos.'
        );

        return false;
    }

    return true;
}

// ------------------------------------------------
// FORM SUBMIT
// ------------------------------------------------
document
.getElementById('formLogin')
.addEventListener(
    'submit',
    function(e) {

        ocultarError();

        // Validar
        if (!validarFormulario()) {

            e.preventDefault();
        }
    }
);

// ------------------------------------------------
// ONLOAD
// ------------------------------------------------
window.onload = function() {

    leerErroresURL();
};