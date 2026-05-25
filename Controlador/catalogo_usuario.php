<?php

header(
    'Content-Type: application/json'
);

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// OBTENER LIBROS
// ------------------------------------------------
try {

    $stmt =
        $pdo->prepare(
            "
            SELECT *
            FROM libros
            ORDER BY id DESC
            "
        );

    $stmt->execute();

    $libros =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    echo json_encode([

        'success' => true,
        'libros' => $libros

    ]);

} catch(Exception $e) {

    echo json_encode([

        'success' => false,
        'error' => $e->getMessage()

    ]);
}

?>