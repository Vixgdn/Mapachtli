// ------------------------------------------------
// MOSTRAR CAMPOS ADMIN
// ------------------------------------------------
function mostrarAdminFields() {

    const adminFields =
        document.getElementById(
            'adminFields'
        );

    // SI EXISTE
    if (adminFields) {

        adminFields.style.display =
            'block';
    }
}

// ------------------------------------------------
// MOSTRAR ERROR
// ------------------------------------------------
function mostrarError(mensaje) {

    const errorBox =
        document.getElementById(
            'errorMessage'
        );

    if (errorBox) {

        errorBox.style.display =
            'block';

        errorBox.innerHTML =
            mensaje;
    }
}

// ------------------------------------------------
// MOSTRAR EXITO
// ------------------------------------------------
function mostrarExito(mensaje) {

    const errorBox =
        document.getElementById(
            'errorMessage'
        );

    if (errorBox) {

        errorBox.style.display =
            'block';

        errorBox.style.background =
            '#16a34a';

        errorBox.style.color =
            '#fff';

        errorBox.innerHTML =
            mensaje;
    }
}

// ------------------------------------------------
// LEER PARAMETROS URL
// ------------------------------------------------
function leerParametrosURL() {

    const url =
        new URLSearchParams(
            window.location.search
        );

    const error =
        url.get('error');

    const success =
        url.get('success');

    // ERROR
    if (error !== null) {

        mostrarError(
            decodeURIComponent(error)
        );
    }

    // SUCCESS
    if (success !== null) {

        mostrarExito(
            decodeURIComponent(success)
        );
    }
}

// ------------------------------------------------
// VALIDAR PASSWORD
// ------------------------------------------------
function validarPassword() {

    const passwordInput =
        document.querySelector(
            'input[name="password"]'
        );

    if (!passwordInput) {

        return false;
    }

    const password =
        passwordInput.value;

    // LONGITUD
    if (password.length < 8) {

        mostrarError(
            'La contraseña debe tener mínimo 8 caracteres.'
        );

        return false;
    }

    // MAYUSCULA
    if (!/[A-Z]/.test(password)) {

        mostrarError(
            'La contraseña debe tener al menos una letra mayúscula.'
        );

        return false;
    }

    // NUMERO
    if (!/[0-9]/.test(password)) {

        mostrarError(
            'La contraseña debe tener al menos un número.'
        );

        return false;
    }

    return true;
}

// ------------------------------------------------
// VALIDAR FORMULARIO
// ------------------------------------------------
function validarFormulario() {

    const nombre =
        document.querySelector(
            'input[name="nombre_completo"]'
        ).value.trim();

    const usuario =
        document.querySelector(
            'input[name="usuario"]'
        ).value.trim();

    const email =
        document.querySelector(
            'input[name="email"]'
        ).value.trim();

    const telefono =
        document.querySelector(
            'input[name="telefono"]'
        ).value.trim();

    // VALIDAR VACIOS
    if (
        nombre === '' ||
        usuario === '' ||
        email === '' ||
        telefono === ''
    ) {

        mostrarError(
            'Todos los campos son obligatorios.'
        );

        return false;
    }

    // VALIDAR EMAIL
    const regexEmail =
        /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;

    if (!regexEmail.test(email)) {

        mostrarError(
            'Correo electrónico inválido.'
        );

        return false;
    }

    // VALIDAR TELEFONO
    if (!/^\\d{10}$/.test(telefono)) {

        mostrarError(
            'El teléfono debe contener 10 dígitos.'
        );

        return false;
    }

    return true;
}

// ------------------------------------------------
// CARGAR PAGINA
// ------------------------------------------------
window.onload = function () {

    mostrarAdminFields();

    leerParametrosURL();
};

// ------------------------------------------------
// VALIDAR FORMULARIO
// ------------------------------------------------
document
.getElementById('formRegistro')
.addEventListener(
    'submit',
    function(e) {

        const validoPassword =
            validarPassword();

        const validoFormulario =
            validarFormulario();

        if (
            !validoPassword ||
            !validoFormulario
        ) {

            e.preventDefault();
        }
    }
);