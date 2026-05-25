<?php

// =====================================================
// inventario_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

try {

    // =================================================
    // DISPONIBLES
    // =================================================

    $sqlDisponible =
        "
        SELECT SUM(nums) AS total
        FROM libros
        WHERE nums > 0
        ";

    $disponibles =
        $pdo->query($sqlDisponible)
            ->fetch(PDO::FETCH_ASSOC)['total'];

    // =================================================
    // PRESTADOS
    // =================================================

    $sqlPrestados =
        "
        SELECT COUNT(*) AS total
        FROM prestamos
        WHERE estado = 'prestado'
        ";

    $prestados =
        $pdo->query($sqlPrestados)
            ->fetch(PDO::FETCH_ASSOC)['total'];

    // =================================================
    // AGOTADOS
    // =================================================

    $sqlAgotados =
        "
        SELECT COUNT(*) AS total
        FROM libros
        WHERE nums = 0
        ";

    $agotados =
        $pdo->query($sqlAgotados)
            ->fetch(PDO::FETCH_ASSOC)['total'];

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
            ->fetch(PDO::FETCH_ASSOC)['total'];

    // =================================================
    // TOTAL
    // =================================================

    $total =
        $disponibles
        +
        $prestados
        +
        $agotados
        +
        $reservas;

    if ($total <= 0) {

        $total = 1;
    }

    // =================================================
    // RESPUESTA
    // =================================================

    echo json_encode([

        'disponibles' =>
            $disponibles,

        'prestados' =>
            $prestados,

        'agotados' =>
            $agotados,

        'reservas' =>
            $reservas,

        'porcentajeDisponible' =>
            ($disponibles / $total) * 100,

        'porcentajePrestado' =>
            ($prestados / $total) * 100,

        'porcentajeAgotado' =>
            ($agotados / $total) * 100,

        'porcentajeReservas' =>
            ($reservas / $total) * 100

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'disponibles' => 0,
        'prestados' => 0,
        'agotados' => 0,
        'reservas' => 0

    ]);
}
?>