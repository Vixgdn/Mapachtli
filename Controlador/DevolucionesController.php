<?php

header(
    'Content-Type: application/json'
);

require_once '../Modelo/Conexion.php';

// =====================================================
// BUSCAR PRESTAMOS
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'GET'
    &&
    isset($_GET['usuario_id'])

) {

    try {

        $usuario_id =
            $_GET['usuario_id'];

        $sql =
            "
            SELECT
                p.id,
                l.title AS libro,
                p.fecha_prestamo,
                p.fecha_devolucion,
                p.estado
            FROM prestamos p
            INNER JOIN libros l
                ON p.libro_id = l.id
            WHERE p.usuario_id = :usuario_id
            AND p.estado != 'devuelto'
            ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':usuario_id' =>
                $usuario_id

        ]);

        echo json_encode([

            'success' => true,

            'prestamos' =>
                $stmt->fetchAll(PDO::FETCH_ASSOC)

        ]);

    } catch(PDOException $e) {

        echo json_encode([

            'success' => false,

            'mensaje' =>
                $e->getMessage()

        ]);
    }

    exit;
}

// =====================================================
// DEVOLVER
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    $_POST['accion'] === 'devolver'

) {

    try {

        $id =
            $_POST['id'];

        $multa =
            $_POST['multa'];

        // ==============================================
        // LIBRO
        // ==============================================

        $sqlLibro =
            "
            SELECT libro_id
            FROM prestamos
            WHERE id = :id
            ";

        $stmtLibro =
            $pdo->prepare($sqlLibro);

        $stmtLibro->execute([

            ':id' =>
                $id

        ]);

        $prestamo =
            $stmtLibro->fetch(PDO::FETCH_ASSOC);

        // ==============================================
        // UPDATE
        // ==============================================

        $sql =
            "
            UPDATE prestamos
            SET
                estado = 'devuelto',
                multa = :multa
            WHERE id = :id
            ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':multa' =>
                $multa,

            ':id' =>
                $id

        ]);

        // ==============================================
        // STOCK
        // ==============================================

        $sqlStock =
            "
            UPDATE libros
            SET nums = nums + 1
            WHERE id = :id
            ";

        $stmtStock =
            $pdo->prepare($sqlStock);

        $stmtStock->execute([

            ':id' =>
                $prestamo['libro_id']

        ]);

        echo json_encode([

            'success' => true

        ]);

    } catch(PDOException $e) {

        echo json_encode([

            'success' => false,

            'mensaje' =>
                $e->getMessage()

        ]);
    }
}
?>