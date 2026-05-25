<?php

session_start();

// Validación de sesión
if (
    !isset($_SESSION['usuario']) &&
    !isset($_SESSION['id_usuario'])
) {

    header('Location: login.php');
    exit;
}

// Cargar vista
require_once '../Vista/registro_estudiante.php';

?>