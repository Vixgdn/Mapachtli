<?php

session_start();

header(
    'Content-Type: application/json'
);

// =====================================================
// VALIDAR
// =====================================================

if (

    isset($_SESSION['id_usuario'])

) {

    echo json_encode([

        'success' => true,

        'usuario' => [

            'id' =>
                $_SESSION['id_usuario'],

            'nombre' =>
                $_SESSION['nombre_usuario']

        ]

    ]);

} else {

    echo json_encode([

        'success' => false

    ]);
}
?>