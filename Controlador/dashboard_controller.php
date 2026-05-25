<?php

// =====================================================
// dashboard_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

try {

    // =================================================
    // LIBROS
    // =================================================

    $sqlLibros =
        "
        SELECT COUNT(*) AS total
        FROM libros
        ";

    $libros =
        $pdo->query($sqlLibros)
            ->fetch(PDO::FETCH_ASSOC);

    // =================================================
    // USUARIOS
    // =================================================

    $sqlUsuarios =
        "
        SELECT COUNT(*) AS total
        FROM usuarios
        WHERE rol = 'usuario'
        ";

    $usuarios =
        $pdo->query($sqlUsuarios)
            ->fetch(PDO::FETCH_ASSOC);

    // =================================================
    // PRESTAMOS
    // =================================================

    $sqlPrestamos =
        "
        SELECT COUNT(*) AS total
        FROM prestamos
        WHERE estado = 'prestado'
        ";

    $prestamos =
        $pdo->query($sqlPrestamos)
            ->fetch(PDO::FETCH_ASSOC);

    // =================================================
    // RESERVAS
    // =================================================

    $sqlReservas =
        "
        SELECT COUNT(*) AS total
        FROM reservas
        ";

    $reservas =
        $pdo->query($sqlReservas)
            ->fetch(PDO::FETCH_ASSOC);

    // =================================================
    // RESPUESTA
    // =================================================

    echo json_encode([

        'success' => true,

        'libros' =>
            $libros['total'],

        'usuarios' =>
            $usuarios['total'],

        'prestamos' =>
            $prestamos['total'],

        'reservas' =>
            $reservas['total']

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>