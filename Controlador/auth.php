<?php

session_start();

// =====================================================
// EVITAR CACHE
// =====================================================

header("Cache-Control: no-cache, no-store, must-revalidate");

header("Pragma: no-cache");

header("Expires: 0");

// =====================================================
// VALIDAR LOGIN
// =====================================================

if (

    !isset($_SESSION['id_usuario'])

) {

    header(
        'Location: ../Vista/login.html'
    );

    exit;
}

?>