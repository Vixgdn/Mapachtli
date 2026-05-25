<?php

// =====================================================
// INICIAR SESION
// =====================================================

session_start();

// =====================================================
// EVITAR CACHE
// =====================================================

header("Cache-Control: no-cache, no-store, must-revalidate");

header("Pragma: no-cache");

header("Expires: 0");

// =====================================================
// LIMPIAR VARIABLES
// =====================================================

$_SESSION = [];

// =====================================================
// ELIMINAR COOKIE DE SESION
// =====================================================

if (

    ini_get("session.use_cookies")

) {

    $params =
        session_get_cookie_params();

    setcookie(

        session_name(),

        '',

        time() - 42000,

        $params["path"],

        $params["domain"],

        $params["secure"],

        $params["httponly"]

    );
}

// =====================================================
// DESTRUIR SESION
// =====================================================

session_unset();

session_destroy();

// =====================================================
// LIMPIAR CACHE NAVEGADOR
// =====================================================

echo "

<script>

    // =================================================
    // LIMPIAR HISTORIAL
    // =================================================

    window.history.pushState(null, null, window.location.href);

    window.onpopstate = function () {

        window.history.go(1);
    };

    // =================================================
    // REDIRECCIONAR
    // =================================================

    window.location.href =
        '../Vista/login.html';

</script>

";

exit;

?>