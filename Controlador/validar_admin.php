<?php

// =====================================================
// INICIAR SESION
// =====================================================

session_start();

// =====================================================
// VALIDAR LOGIN
// =====================================================

if (

    !isset($_SESSION['usuario'])
    ||
    !isset($_SESSION['rol'])

) {

    header(
        "Location: ../Vista/login.html"
    );

    exit;
}

// =====================================================
// VALIDAR ROL ADMIN
// =====================================================

if (

    $_SESSION['rol'] !== 'admin'

) {

    session_destroy();

    header(
        "Location: ../Vista/login.html"
    );

    exit;
}
?>