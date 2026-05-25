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

$notificaciones = [];

$status_message = "";

$hay_notificaciones =
    false;

// ------------------------------------------------
// OBTENER PRESTAMOS
// ------------------------------------------------
try {

    $stmt_prestamos =
        $pdo->prepare(
            "
            SELECT
                P.id,

                L.title,

                P.fecha_prestamo,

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

    // Recorrer préstamos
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

        // Base
        $notificacion = [

            'id' =>
                $prestamo['id'],

            'titulo' =>
                $prestamo['title'],

            'limite' =>
                $prestamo['fecha_limite'],

            'mensaje' => "",

            'tipo' => ""
        ];

        // 2 días restantes
        if ($dias_restantes == 2) {

            $notificacion['mensaje'] =
                "Recordatorio:
                quedan 2 días.";

            $notificacion['tipo'] =
                'warning';

            $notificaciones[] =
                $notificacion;

        // Atraso
        } elseif (
            $dias_restantes < 0
        ) {

            $dias_atraso =
                abs(
                    $dias_restantes
                );

            $notificacion['mensaje'] =
                "Libro atrasado
                $dias_atraso día(s).";

            $notificacion['tipo'] =
                'danger';

            $notificaciones[] =
                $notificacion;

        // Próxima devolución
        } elseif (
            $dias_restantes <= 7
        ) {

            $notificacion['mensaje'] =
                "Préstamo vence en
                $dias_restantes días.";

            $notificacion['tipo'] =
                'info';

            $notificaciones[] =
                $notificacion;
        }
    }

} catch (PDOException $e) {

    $status_message =
        "Error:
        " .
        $e->getMessage();
}

// ------------------------------------------------
// BADGE
// ------------------------------------------------
$hay_notificaciones =
    !empty($notificaciones);

// ------------------------------------------------
// MARCAR LEIDO
// ------------------------------------------------
if (
    isset($_GET['clear_status'])
    &&
    $_GET['clear_status']
        == 'true'
) {

    $status_message =
        "Notificaciones leídas.";
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/notificaciones.html';

?>