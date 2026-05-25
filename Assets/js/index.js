// ------------------------------------------------
// MOSTRAR REGISTER
// ------------------------------------------------
function showRegister() {

    document.getElementById(
        'loginScreen'
    ).style.display = 'none';

    document.getElementById(
        'registerScreen'
    ).style.display = 'block';
}

// ------------------------------------------------
// MOSTRAR LOGIN
// ------------------------------------------------
function showLogin() {

    document.getElementById(
        'registerScreen'
    ).style.display = 'none';

    document.getElementById(
        'loginScreen'
    ).style.display = 'block';
}

// ------------------------------------------------
// LOGOUT
// ------------------------------------------------
function logout() {

    document.getElementById(
        'menuScreen'
    ).style.display = 'none';

    document.getElementById(
        'loginScreen'
    ).style.display = 'block';
}