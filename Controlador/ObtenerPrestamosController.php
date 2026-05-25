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

            p.id,

            u.nombre_completo AS usuario,

            l.title AS libro,

            p.fecha_prestamo,

            p.fecha_devolucion,

            p.estado,

            p.multa

        FROM prestamos p

        INNER JOIN usuarios u
            ON p.usuario_id = u.id

        INNER JOIN libros l
            ON p.libro_id = l.id

        ORDER BY p.id DESC

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute();

    $prestamos =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // ------------------------------------------------
    // CONTADORES
    // ------------------------------------------------
    $totalPrestamos =
        count($prestamos);

    $prestados =
        0;

    $retrasados =
        0;

    $devueltos =
        0;

    // ------------------------------------------------
    // GRAFICA
    // ------------------------------------------------
    $grafica = [];

    foreach($prestamos as $prestamo) {

        // --------------------------------------------
        // ESTADOS
        // --------------------------------------------
        if (
            $prestamo['estado']
            ===
            'prestado'
        ) {

            $prestados++;
        }

        if (
            $prestamo['estado']
            ===
            'retrasado'
        ) {

            $retrasados++;
        }

        if (
            $prestamo['estado']
            ===
            'devuelto'
        ) {

            $devueltos++;
        }

        // --------------------------------------------
        // LIBROS MAS PRESTADOS
        // --------------------------------------------
        $titulo =
            $prestamo['libro'];

        if (
            isset($grafica[$titulo])
        ) {

            $grafica[$titulo]++;

        } else {

            $grafica[$titulo] = 1;
        }
    }

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode([

        'totalPrestamos' =>
            $totalPrestamos,

        'prestamosActivos' =>
            $prestados,

        'prestamosVencidos' =>
            $retrasados,

        'prestamosDevueltos' =>
            $devueltos,

        'grafica' =>
            $grafica,

        'prestamos' =>
            $prestamos

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'error' =>
            $e->getMessage()

    ]);
}
?>