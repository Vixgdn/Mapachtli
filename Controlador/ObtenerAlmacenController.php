<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// JSON
// ------------------------------------------------
header(
    'Content-Type: application/json'
);

try {

    // ------------------------------------------------
    // CONSULTA
    // ------------------------------------------------
    $sql = "

        SELECT
            id,
            title,
            author,
            categoria,
            nums,
            estado,
            reporte
        FROM libros
        ORDER BY id DESC

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute();

    $libros =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // ------------------------------------------------
    // CONTADORES
    // ------------------------------------------------
    $total =
        count($libros);

    $disponibles =
        0;

    $prestamo =
        0;

    $reportados =
        0;

    foreach($libros as $libro) {

        // DISPONIBLES
        if (

            $libro['estado']
            ===
            'disponible'

        ) {

            $disponibles++;
        }

        // PRESTAMO
        if (

            $libro['estado']
            ===
            'prestamo'

        ) {

            $prestamo++;
        }

        // REPORTADOS
        if (

            $libro['reporte']
            ===
            'si'

        ) {

            $reportados++;
        }
    }

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode([

        'total' =>
            $total,

        'disponibles' =>
            $disponibles,

        'prestamo' =>
            $prestamo,

        'reportados' =>
            $reportados,

        'libros' =>
            $libros

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'error' =>
            $e->getMessage()
    ]);
}
?>