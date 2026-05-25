<?php

// =====================================================
// JSON
// =====================================================

header(
    'Content-Type: application/json'
);

// =====================================================
// ERRORES
// =====================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =====================================================
// CONEXION
// =====================================================

require_once '../Modelo/Conexion.php';

// =====================================================
// APROBAR RESERVA
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_POST['accion'])
    &&
    $_POST['accion'] === 'aprobar'

) {

    try {

        $id =
            $_POST['id'];

        // =================================================
        // RESERVA
        // =================================================

        $sqlReserva =
            "
            SELECT *
            FROM reservas
            WHERE id = :id
            ";

        $stmtReserva =
            $pdo->prepare($sqlReserva);

        $stmtReserva->execute([

            ':id' =>
                $id

        ]);

        $reserva =
            $stmtReserva->fetch(PDO::FETCH_ASSOC);

        // =================================================
        // VALIDAR
        // =================================================

        if (!$reserva) {

            echo json_encode([

                'success' => false,

                'mensaje' =>
                    'Reserva no encontrada'

            ]);

            exit;
        }

        // =================================================
        // FECHAS
        // =================================================

        $fechaPrestamo =
            date('Y-m-d');

        $fechaDevolucion =
            date(
                'Y-m-d',
                strtotime('+7 days')
            );

        // =================================================
        // INSERT PRESTAMO
        // =================================================

        $sqlPrestamo =
            "
            INSERT INTO prestamos
            (
                usuario_id,
                libro_id,
                fecha_prestamo,
                fecha_devolucion,
                estado,
                multa
            )
            VALUES
            (
                :usuario_id,
                :libro_id,
                :fecha_prestamo,
                :fecha_devolucion,
                'prestado',
                0
            )
            ";

        $stmtPrestamo =
            $pdo->prepare($sqlPrestamo);

        $stmtPrestamo->execute([

            ':usuario_id' =>
                $reserva['usuario_id'],

            ':libro_id' =>
                $reserva['libro_id'],

            ':fecha_prestamo' =>
                $fechaPrestamo,

            ':fecha_devolucion' =>
                $fechaDevolucion

        ]);

        // =================================================
        // STOCK
        // =================================================

        $sqlStock =
            "
            UPDATE libros
            SET nums = nums - 1
            WHERE id = :id
            ";

        $stmtStock =
            $pdo->prepare($sqlStock);

        $stmtStock->execute([

            ':id' =>
                $reserva['libro_id']

        ]);

        // =================================================
        // ELIMINAR RESERVA
        // =================================================

        $sqlDelete =
            "
            DELETE FROM reservas
            WHERE id = :id
            ";

        $stmtDelete =
            $pdo->prepare($sqlDelete);

        $stmtDelete->execute([

            ':id' =>
                $id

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

    exit;
}

// =====================================================
// LISTAR RESERVAS
// =====================================================

try {

    $sql =
        "
        SELECT
            r.id,
            r.fecha_reserva,
            l.title AS libro,
            u.usuario
        FROM reservas r

        INNER JOIN libros l
            ON r.libro_id = l.id

        INNER JOIN usuarios u
            ON r.usuario_id = u.id

        ORDER BY r.id DESC
        ";

    $stmt =
        $pdo->query($sql);

    echo json_encode([

        'success' => true,

        'reservas' =>
            $stmt->fetchAll(PDO::FETCH_ASSOC)

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>