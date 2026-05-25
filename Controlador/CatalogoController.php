<?php

session_start();

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// VALIDAR SESION
// ------------------------------------------------
if (!isset($_SESSION['id_usuario'])) {

    header('Location: login_usuario.php');

    exit;
}

// ------------------------------------------------
// VARIABLES
// ------------------------------------------------
$usuario_id =
    $_SESSION['id_usuario'];

$usuario_sesion_nombre =
    $_SESSION['nombre_usuario'];

$mensaje_reserva = "";

$notificaciones = [];

$status_message_notif = "";

// ------------------------------------------------
// NOTIFICACIONES
// ------------------------------------------------
try {

    $stmt_prestamos =
        $pdo->prepare(
            "
            SELECT
                P.id,
                P.fecha_devolucion
                    AS fecha_limite
            FROM prestamos P
            INNER JOIN libros L
                ON P.libro_id = L.id
            WHERE
                P.usuario_id = :user_id
                AND P.fecha_devolucion
                    IS NOT NULL
            ORDER BY
                P.fecha_devolucion ASC
            "
        );

    $stmt_prestamos->execute([
        ':user_id' =>
            $usuario_id
    ]);

    $prestamos_activos =
        $stmt_prestamos->fetchAll(
            PDO::FETCH_ASSOC
        );

    $hoy =
        new DateTime();

    foreach (
        $prestamos_activos
        as $prestamo
    ) {

        $fecha_limite =
            new DateTime(
                $prestamo['fecha_limite']
            );

        $intervalo =
            $hoy->diff(
                $fecha_limite
            );

        $dias_restantes =
            (int)
            $intervalo->format('%r%a');

        if ($dias_restantes <= 7) {

            $notificaciones[] = true;
        }
    }

} catch (PDOException $e) {

    $status_message_notif =
        "Error notificaciones.";
}

$hay_notificaciones =
    !empty($notificaciones);

// ------------------------------------------------
// RESERVAR LIBRO
// ------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD']
        === 'POST'
    &&
    isset($_POST['reservar_libro_id'])
) {

    $libro_id =
        intval(
            $_POST['reservar_libro_id']
        );

    $pdo->beginTransaction();

    try {

        // Stock
        $stmt_check =
            $pdo->prepare(
                "
                SELECT nums
                FROM libros
                WHERE id = ?
                "
            );

        $stmt_check->execute([
            $libro_id
        ]);

        $libro =
            $stmt_check->fetch(
                PDO::FETCH_ASSOC
            );

        // Reservado
        $stmt_reserved =
            $pdo->prepare(
                "
                SELECT COUNT(*)
                FROM reservas
                WHERE
                    usuario_id = ?
                    AND libro_id = ?
                "
            );

        $stmt_reserved->execute([
            $usuario_id,
            $libro_id
        ]);

        $already_reserved =
            $stmt_reserved->fetchColumn();

        // Ya reservado
        if ($already_reserved > 0) {

            throw new Exception(
                "Libro ya reservado."
            );
        }

        // Disponible
        if (
            $libro &&
            $libro['nums'] > 0
        ) {

            // Descontar stock
            $pdo->prepare(
                "
                UPDATE libros
                SET nums = nums - 1
                WHERE id = ?
                "
            )->execute([
                $libro_id
            ]);

            // Insertar reserva
            $pdo->prepare(
                "
                INSERT INTO reservas
                (
                    usuario_id,
                    libro_id,
                    fecha_reserva
                )
                VALUES
                (
                    ?, ?, NOW()
                )
                "
            )->execute([
                $usuario_id,
                $libro_id
            ]);

            $pdo->commit();

            $mensaje_reserva =
                "Reserva exitosa.";

        } else {

            throw new Exception(
                "Sin stock."
            );
        }

    } catch (Exception $e) {

        $pdo->rollBack();

        $mensaje_reserva =
            $e->getMessage();
    }
}

// ------------------------------------------------
// LIBROS
// ------------------------------------------------
try {

    $sql =
        "
        SELECT *
        FROM libros
        ORDER BY id DESC
        ";

    $stmt =
        $pdo->query($sql);

    $todos_libros =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // Carrusel
    $libros_carrusel =
        array_slice(
            $todos_libros,
            0,
            6
        );

    // Catálogo
    $libros_catalogo =
        $todos_libros;

} catch (PDOException $e) {

    die(
        "Error:
        " .
        $e->getMessage()
    );
}

// ------------------------------------------------
// FUNCION COLOR
// ------------------------------------------------
function getColorPortada($id) {

    $colors = [
        'bg-blue-500',
        'bg-indigo-500',
        'bg-purple-500',
        'bg-teal-500',
        'bg-rose-500'
    ];

    return
        $colors[
            $id % count($colors)
        ];
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/catalogo.html';

?>