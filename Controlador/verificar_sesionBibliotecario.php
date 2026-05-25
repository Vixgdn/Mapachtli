<?php

// =====================================================
// SESION
// =====================================================

session_start();

// =====================================================
// JSON
// =====================================================

header(
    'Content-Type: application/json'
);

// =====================================================
// VALIDAR
// =====================================================

if (

    isset($_SESSION['id_usuario'])
    &&
    isset($_SESSION['rol'])
    &&
    $_SESSION['rol'] === 'bibliotecario'

) {

    echo json_encode([

        'success' => true,

        'usuario' => [

            'id' =>
                $_SESSION['id_usuario'],

            'nombre' =>
                $_SESSION['nombre_usuario'],

            'rol' =>
                $_SESSION['rol']

        ]

    ]);

} else {

    echo json_encode([

        'success' => false

    ]);
}
?>