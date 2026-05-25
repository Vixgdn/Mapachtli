<?php

session_start();

// ------------------------------------------------
// VALIDAR SESION
// ------------------------------------------------
if (!isset($_SESSION['usuario'])) {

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

// ------------------------------------------------
// OBTENER USUARIO
// ------------------------------------------------
$nombre_usuario_sesion =
    $_SESSION['usuario'];

$user_id = null;

// Buscar ID usuario
$stmt_user =
    $conn->prepare(
        "
        SELECT id
        FROM usuarios
        WHERE username = ?
        "
    );

if ($stmt_user === false) {

    die(
        "Error consulta usuario: "
        .
        $conn->error
    );
}

$stmt_user->bind_param(
    "s",
    $nombre_usuario_sesion
);

$stmt_user->execute();

$resultado_user =
    $stmt_user->get_result();

// Existe
if (
    $fila_user =
    $resultado_user->fetch_assoc()
) {

    $user_id =
        $fila_user['id'];

} else {

    die(
        "No se encontró usuario."
    );
}

$stmt_user->close();

// ------------------------------------------------
// CONSULTAR RESERVAS
// ------------------------------------------------
$reservas = null;

if ($user_id !== null) {

    $sql =
        "
        SELECT
            r.id,

            l.title AS titulo_libro,

            r.fecha_reserva,

            r.estado

        FROM reservas r

        INNER JOIN libros l
            ON r.libro_id = l.id

        WHERE
            r.usuario_id = ?
            AND r.estado = 'pendiente'

        ORDER BY
            r.fecha_reserva ASC
        ";

    $stmt_reservas =
        $conn->prepare($sql);

    if (
        $stmt_reservas === false
    ) {

        die(
            "Error reservas: "
            .
            $conn->error
        );
    }

    $stmt_reservas->bind_param(
        "i",
        $user_id
    );

    $stmt_reservas->execute();

    $reservas =
        $stmt_reservas->get_result();

    $stmt_reservas->close();
}

$conn->close();

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/mis_reservas_usuario.html';

?>