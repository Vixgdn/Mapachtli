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

$prestamos_activos = [];

$error_busqueda = "";

$hoy =
    new DateTime();

$notificaciones = [];

// ------------------------------------------------
// NOTIFICACIONES
// ------------------------------------------------
try {

    $stmt_notif =
        $pdo->prepare(
            "
            SELECT fecha_devolucion
            FROM prestamos
            WHERE
                usuario_id = :user_id
                AND fecha_devolucion
                    IS NOT NULL
            "
        );

    $stmt_notif->execute([
        ':user_id' =>
            $usuario_id
    ]);

    $all_loans =
        $stmt_notif->fetchAll(
            PDO::FETCH_ASSOC
        );

    foreach ($all_loans as $loan) {

        $f_lim =
            new DateTime(
                $loan['fecha_devolucion']
            );

        $inter =
            $hoy->diff($f_lim);

        $d_rest =
            (int)
            $inter->format('%r%a');

        if ($d_rest <= 7) {

            $notificaciones[] = true;
        }
    }

} catch (PDOException $e) {

    // Silent fail
}

$hay_notificaciones =
    !empty($notificaciones);

// ------------------------------------------------
// CONSULTA PRESTAMOS
// ------------------------------------------------
try {

    $sql =
        "
        SELECT
            L.title AS titulo,

            P.fecha_prestamo,

            P.fecha_devolucion

        FROM prestamos P

        INNER JOIN libros L
            ON P.libro_id = L.id

        WHERE
            P.usuario_id = :user_id
            AND P.fecha_devolucion
                IS NOT NULL

        ORDER BY
            P.fecha_devolucion ASC
        ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' =>
            $usuario_id
    ]);

    $prestamos_activos =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

} catch (PDOException $e) {

    $error_busqueda =
        "Error:
        " .
        $e->getMessage();
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/prestamos_activos.html';

?>