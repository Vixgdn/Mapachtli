<?php

session_start();

// Validar sesión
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
// ACTUALIZAR FECHA
// ------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_fecha_devolucion'])
) {

    $prestamo_id =
        (int)$_POST['update_fecha_devolucion'];

    $nueva_fecha =
        $conn->real_escape_string(
            $_POST['nueva_fecha']
        );

    $sql = "
        UPDATE prestamos
        SET fecha_devolucion =
            '$nueva_fecha'
        WHERE id = $prestamo_id
    ";

    if ($conn->query($sql)) {

        echo json_encode([
            'success' => true,
            'message' =>
                'Fecha actualizada.'
        ]);

    } else {

        echo json_encode([
            'success' => false,
            'message' =>
                'Error: ' . $conn->error
        ]);
    }

    exit;
}

// ------------------------------------------------
// BUSCAR PRESTAMOS
// ------------------------------------------------
if (isset($_GET['search_query'])) {

    $search =
        $conn->real_escape_string(
            $_GET['search_query']
        );

    // Usuario
    $userSql = "
        SELECT
            id,
            nombre
        FROM usuarios_biblioteca
        WHERE
            nombre LIKE '%$search%'
            OR id = '$search'
        LIMIT 1
    ";

    $userResult =
        $conn->query($userSql);

    $user =
        $userResult->fetch_assoc();

    // No encontrado
    if (!$user) {

        echo "
            <div class='p-8 text-center'>
                Usuario no encontrado.
            </div>
        ";

        exit;
    }

    $userId =
        $user['id'];

    // Prestamos
    $sql = "
        SELECT
            p.id,
            l.title,
            p.fecha_prestamo,
            p.fecha_devolucion
        FROM prestamos p
        INNER JOIN libros l
            ON p.libro_id = l.id
        WHERE p.usuario_id = $userId
    ";

    $result =
        $conn->query($sql);

    // HTML AJAX
    $html = "";

    while (
        $row =
        $result->fetch_assoc()
    ) {

        $html .= "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['fecha_prestamo']}</td>
                <td>{$row['fecha_devolucion']}</td>
            </tr>
        ";
    }

    echo $html;

    exit;
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/renovaciones.html';

?>