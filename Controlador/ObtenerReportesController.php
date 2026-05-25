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

            r.id,

            u.nombre_completo AS usuario,

            l.title AS libro,

            r.reporte,

            r.motivo,

            r.fecha,

            r.estado

        FROM reportes_libros r

        INNER JOIN usuarios u
            ON r.id_usuario = u.id

        INNER JOIN libros l
            ON r.id_libro = l.id

        ORDER BY r.id DESC

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute();

    $reportes =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // ------------------------------------------------
    // CONTADORES
    // ------------------------------------------------
    $totalReportes =
        count($reportes);

    $librosReportados =
        count($reportes);

    // ------------------------------------------------
    // USUARIOS
    // ------------------------------------------------
    $usuarios = [];

    foreach($reportes as $reporte) {

        $usuarios[] =
            $reporte['usuario'];
    }

    $usuariosReportes =
        count(
            array_unique(
                $usuarios
            )
        );

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode([

        'totalReportes' =>
            $totalReportes,

        'librosReportados' =>
            $librosReportados,

        'usuariosReportes' =>
            $usuariosReportes,

        'reportes' =>
            $reportes

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'error' =>
            $e->getMessage()

    ]);
}
?>