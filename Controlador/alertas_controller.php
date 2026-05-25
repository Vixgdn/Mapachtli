<?php

// =====================================================
// alertas_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

$alertas = [];

try {

    // =================================================
    // STOCK BAJO
    // =================================================

    $sql =
        "
        SELECT title, nums
        FROM libros
        WHERE nums <= 2
        ";

    $stmt =
        $pdo->query($sql);

    while (

        $row =
            $stmt->fetch(PDO::FETCH_ASSOC)

    ) {

        $alertas[] =
            "Stock bajo: {$row['title']} ({$row['nums']} disponibles)";
    }

    // =================================================
    // PRESTAMOS VENCIDOS
    // =================================================

    $sql2 =
        "
        SELECT COUNT(*) AS total
        FROM prestamos
        WHERE fecha_devolucion < CURDATE()
        AND estado = 'prestado'
        ";

    $stmt2 =
        $pdo->query($sql2);

    $vencidos =
        $stmt2->fetch(PDO::FETCH_ASSOC);

    if (

        $vencidos['total'] > 0

    ) {

        $alertas[] =
            "{$vencidos['total']} préstamos vencidos";
    }

    echo json_encode([

        'alertas' =>
            $alertas

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'alertas' => []

    ]);
}
?>