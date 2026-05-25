<?php

// =====================================================
// ERRORES
// =====================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =====================================================
// JSON
// =====================================================

header(
    'Content-Type: application/json'
);

// =====================================================
// CONEXION
// =====================================================

require_once '../Modelo/Conexion.php';

// =====================================================
// USUARIOS
// =====================================================

if (isset($_GET['usuarios'])) {

    $sql =
        "
        SELECT
            id,
            usuario
        FROM usuarios
        ORDER BY usuario ASC
        ";

    $stmt =
        $pdo->query($sql);

    echo json_encode([

        'usuarios' =>
            $stmt->fetchAll(PDO::FETCH_ASSOC)

    ]);

    exit;
}

// =====================================================
// LIBROS
// =====================================================

if (isset($_GET['libros'])) {

    $sql =
        "
        SELECT
            id,
            title
        FROM libros
        WHERE nums > 0
        ORDER BY title ASC
        ";

    $stmt =
        $pdo->query($sql);

    echo json_encode([

        'libros' =>
            $stmt->fetchAll(PDO::FETCH_ASSOC)

    ]);

    exit;
}

// =====================================================
// NUEVO PRESTAMO
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_POST['accion'])
    &&
    $_POST['accion'] === 'prestamo'

) {

    try {

        // =================================================
        // DATOS
        // =================================================

        $usuario_id =
            $_POST['usuario_id'];

        $libro_id =
            $_POST['libro_id'];

        $fecha_prestamo =
            $_POST['fecha_prestamo'];

        $fecha_devolucion =
            $_POST['fecha_devolucion'];

        // =================================================
        // VALIDAR STOCK
        // =================================================

        $sqlStock =
            "
            SELECT nums
            FROM libros
            WHERE id = :id
            ";

        $stmtStock =
            $pdo->prepare($sqlStock);

        $stmtStock->execute([

            ':id' =>
                $libro_id

        ]);

        $libro =
            $stmtStock->fetch(PDO::FETCH_ASSOC);

        // =================================================
        // STOCK VACIO
        // =================================================

        if (

            !$libro
            ||
            $libro['nums'] <= 0

        ) {

            echo json_encode([

                'success' => false,

                'mensaje' =>
                    'No hay stock disponible'

            ]);

            exit;
        }

        // =================================================
        // INSERT
        // =================================================

        $sql =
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

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':usuario_id' =>
                $usuario_id,

            ':libro_id' =>
                $libro_id,

            ':fecha_prestamo' =>
                $fecha_prestamo,

            ':fecha_devolucion' =>
                $fecha_devolucion

        ]);

        // =================================================
        // RESTAR STOCK
        // =================================================

        $sqlUpdate =
            "
            UPDATE libros
            SET nums = nums - 1
            WHERE id = :id
            ";

        $stmtUpdate =
            $pdo->prepare($sqlUpdate);

        $stmtUpdate->execute([

            ':id' =>
                $libro_id

        ]);

        // =================================================
        // RESPUESTA
        // =================================================

        echo json_encode([

            'success' => true,

            'mensaje' =>
                'Préstamo registrado'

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
// DEVOLVER LIBRO
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_POST['accion'])
    &&
    $_POST['accion'] === 'devolver'

) {

    try {

        $id =
            $_POST['id'];

        // =================================================
        // OBTENER LIBRO
        // =================================================

        $sqlPrestamo =
            "
            SELECT libro_id
            FROM prestamos
            WHERE id = :id
            ";

        $stmtPrestamo =
            $pdo->prepare($sqlPrestamo);

        $stmtPrestamo->execute([

            ':id' =>
                $id

        ]);

        $prestamo =
            $stmtPrestamo->fetch(PDO::FETCH_ASSOC);

        // =================================================
        // CAMBIAR ESTADO
        // =================================================

        $sql =
            "
            UPDATE prestamos
            SET estado = 'devuelto'
            WHERE id = :id
            ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':id' =>
                $id

        ]);

        // =================================================
        // SUMAR STOCK
        // =================================================

        $sqlLibro =
            "
            UPDATE libros
            SET nums = nums + 1
            WHERE id = :id
            ";

        $stmtLibro =
            $pdo->prepare($sqlLibro);

        $stmtLibro->execute([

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

    exit;
}

// =====================================================
// LISTAR PRESTAMOS
// =====================================================

try {

    $sql =
        "
        SELECT
            p.id,
            u.usuario,
            l.title AS libro,
            p.fecha_prestamo,
            p.fecha_devolucion,
            p.estado
        FROM prestamos p
        INNER JOIN usuarios u
            ON p.usuario_id = u.id
        INNER JOIN libros l
            ON p.libro_id = l.id
        ORDER BY p.id DESC
        ";

    $stmt =
        $pdo->query($sql);

    $prestamos =
        $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([

        'success' => true,

        'prestamos' =>
            $prestamos

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>