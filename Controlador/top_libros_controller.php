<?php

// =====================================================
// top_libros_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

try {

    $sql =
        "
        SELECT
            l.title,
            COUNT(*) AS total
        FROM prestamos p
        INNER JOIN libros l
            ON p.libro_id = l.id
        GROUP BY l.title
        ORDER BY total DESC
        LIMIT 10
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
            $row['title'];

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