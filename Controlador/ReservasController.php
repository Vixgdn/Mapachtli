<?php

session_start();

// ------------------------------------------------
// VALIDAR SESION
// ------------------------------------------------
if (
    !isset($_SESSION['usuario']) &&
    !isset($_SESSION['id_usuario'])
) {

    header('Location: login.php');

    exit;
}

// ------------------------------------------------
// CONEXION
// ------------------------------------------------
require_once '../Modelo/Conexion.php';

$conn->set_charset("utf8");

// ------------------------------------------------
// VARIABLES
// ------------------------------------------------
$mensaje = "";

$tipo_mensaje = "";

// ------------------------------------------------
// HACER PRESTAMO
// ------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD']
        === 'POST' &&
    isset($_POST['accion']) &&
    $_POST['accion'] === 'hacer_prestamo'
) {

    $reserva_id =
        filter_input(
            INPUT_POST,
            'reserva_id',
            FILTER_VALIDATE_INT
        );

    $fecha_prestamo =
        date('Y-m-d');

    $fecha_devolucion_limite =
        date(
            'Y-m-d',
            strtotime('+15 days')
        );

    if ($reserva_id) {

        $conn->begin_transaction();

        try {

            // Buscar reserva
            $stmt =
                $conn->prepare(
                    "
                    SELECT
                        libro_id,
                        usuario_id
                    FROM reservas
                    WHERE
                        id = ?
                        AND estado = 'pendiente'
                    "
                );

            if ($stmt === false) {

                throw new Exception(
                    "Error consulta."
                );
            }

            $stmt->bind_param(
                "i",
                $reserva_id
            );

            $stmt->execute();

            $resultado =
                $stmt->get_result();

            // Existe reserva
            if (
                $fila =
                $resultado->fetch_assoc()
            ) {

                $libro_id =
                    $fila['libro_id'];

                $usuario_id =
                    $fila['usuario_id'];

                // Crear préstamo
                $stmt_prestamo =
                    $conn->prepare(
                        "
                        INSERT INTO prestamos
                        (
                            libro_id,
                            usuario_id,
                            fecha_prestamo,
                            fecha_devolucion
                        )
                        VALUES
                        (?, ?, ?, ?)
                        "
                    );

                if (
                    $stmt_prestamo === false
                ) {

                    throw new Exception(
                        "Error préstamo."
                    );
                }

                $stmt_prestamo->bind_param(
                    "iiss",
                    $libro_id,
                    $usuario_id,
                    $fecha_prestamo,
                    $fecha_devolucion_limite
                );

                if (
                    !$stmt_prestamo->execute()
                ) {

                    throw new Exception(
                        "Error insertar préstamo."
                    );
                }

                // Procesar reserva
                $stmt_reserva =
                    $conn->prepare(
                        "
                        UPDATE reservas
                        SET estado = 'procesada'
                        WHERE id = ?
                        "
                    );

                $stmt_reserva->bind_param(
                    "i",
                    $reserva_id
                );

                if (
                    !$stmt_reserva->execute()
                ) {

                    throw new Exception(
                        "Error reserva."
                    );
                }

                // Stock
                $stmt_stock =
                    $conn->prepare(
                        "
                        UPDATE libros
                        SET nums = nums - 1
                        WHERE
                            id = ?
                            AND nums > 0
                        "
                    );

                $stmt_stock->bind_param(
                    "i",
                    $libro_id
                );

                $stmt_stock->execute();

                $conn->commit();

                $mensaje =
                    "Reserva aprobada.";

                $tipo_mensaje =
                    "success";

            } else {

                $mensaje =
                    "Reserva inválida.";

                $tipo_mensaje =
                    "error";
            }

        } catch (Exception $e) {

            $conn->rollback();

            $mensaje =
                "Error: " .
                $e->getMessage();

            $tipo_mensaje =
                "error";
        }

        // Redirección
        header(
            "Location: mis_reservas.php?msg="
            .
            urlencode($mensaje)
            .
            "&type="
            .
            urlencode($tipo_mensaje)
        );

        exit;
    }
}

// ------------------------------------------------
// MENSAJES GET
// ------------------------------------------------
if (isset($_GET['msg'])) {

    $mensaje =
        urldecode(
            $_GET['msg']
        );

    $tipo_mensaje =
        isset($_GET['type'])
        ?
        urldecode($_GET['type'])
        :
        'info';
}

// ------------------------------------------------
// CONSULTA RESERVAS
// ------------------------------------------------
$sql = "
    SELECT
        r.id,

        l.title AS titulo_libro,

        u.nombre AS nombre_usuario,

        r.fecha_reserva

    FROM reservas r

    INNER JOIN libros l
        ON r.libro_id = l.id

    INNER JOIN usuarios_biblioteca u
        ON r.usuario_id = u.id

    WHERE r.estado = 'pendiente'

    ORDER BY r.fecha_reserva ASC
";

$reservas =
    $conn->query($sql);

// Error SQL
if ($reservas === false) {

    die(
        "Error SQL: "
        .
        $conn->error
    );
}

$conn->close();

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/mis_reservas.html';

?>