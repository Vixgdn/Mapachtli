<?php

// =====================================================
// grafica_movimientos_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

try {

    $sql =
        "
        SELECT
            DATE(fecha_prestamo) AS fecha,
            COUNT(*) AS total
        FROM prestamos
        GROUP BY DATE(fecha_prestamo)
        ORDER BY fecha ASC
        LIMIT 7
        ";

    $stmt =
        $pdo->query($sql);

    $labels = [];

    $valores = [];

    while (

        $row =
            $stmt->fetch(PDO::FETCH_ASSOC)

    ) {

        $labels[] =
            $row['fecha'];

        $valores[] =
            $row['total'];
    }

    echo json_encode([

        'labels' =>
            $labels,

        'valores' =>
            $valores

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'labels' => [],
        'valores' => []

    ]);
}
?>