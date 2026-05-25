<?php

// =====================================================
// actividad_controller.php
// =====================================================

require_once '../Modelo/Conexion.php';

header(
    'Content-Type: application/json'
);

try {

    $sql =
        "
        SELECT
            u.usuario,
            l.title,
            p.fecha_prestamo
        FROM prestamos p
        INNER JOIN usuarios u
            ON p.usuario_id = u.id
        INNER JOIN libros l
            ON p.libro_id = l.id
        ORDER BY p.id DESC
        LIMIT 15
        ";

    $stmt =
        $pdo->query($sql);

    $actividad = [];

    while (

        $row =
            $stmt->fetch(PDO::FETCH_ASSOC)

    ) {

        $actividad[] = [

            'usuario' =>
                $row['usuario'],

            'accion' =>
                "Préstamo → {$row['title']}",

            'hora' =>
                $row['fecha_prestamo']

        ];
    }

    echo json_encode([

        'actividad' =>
            $actividad

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'actividad' => []

    ]);
}
?>