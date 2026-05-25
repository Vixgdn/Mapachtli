<?php

session_start();

// Validación sesión
if (
    !isset($_SESSION['usuario']) &&
    !isset($_SESSION['id_usuario'])
) {

    header('Location: login.php');
    exit;
}

require_once '../Modelo/Conexion.php';

// Guardar cambios
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action']) &&
    $_POST['action'] === 'save_data_and_photo'
) {

    $id = intval($_POST['id_estudiante'] ?? 0);

    $telefono =
        $_POST['telefono'] ?? '';

    $correo =
        $_POST['correo'] ?? '';

    if ($id <= 0) {

        echo json_encode([
            'status' => 'error',
            'message' => 'ID inválido'
        ]);

        exit;
    }

    // Imagen
    $fotoSqlFragment = "";

    if (
        isset($_FILES['foto_archivo']) &&
        $_FILES['foto_archivo']['error']
            === UPLOAD_ERR_OK
    ) {

        $fotoData = addslashes(
            file_get_contents(
                $_FILES['foto_archivo']['tmp_name']
            )
        );

        $fotoSqlFragment =
            ", foto = '$fotoData'";
    }

    // Actualizar
    $sql = "
        UPDATE usuarios_biblioteca
        SET
            telefono = '$telefono',
            email = '$correo'
            $fotoSqlFragment
        WHERE id = $id
    ";

    if ($conn->query($sql) === TRUE) {

        echo json_encode([
            'status' => 'success',
            'message' =>
                'Datos actualizados'
        ]);

    } else {

        echo json_encode([
            'status' => 'error',
            'message' =>
                'Error SQL'
        ]);
    }

    exit;
}

// Navegación
$id_editar =
    isset($_GET['id'])
    ? intval($_GET['id'])
    : 0;

$modo_edicion = false;

$estudiante = null;

$lista_estudiantes = null;

// Editar
if ($id_editar > 0) {

    $modo_edicion = true;

    $sql = "
        SELECT *
        FROM usuarios_biblioteca
        WHERE id = $id_editar
        LIMIT 1
    ";

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {

        $estudiante =
            $res->fetch_assoc();
    }

// Lista
} else {

    $sql = "
        SELECT
            id,
            numero_control,
            nombre,
            carrera,
            email,
            foto
        FROM usuarios_biblioteca
        ORDER BY id DESC
    ";

    $lista_estudiantes =
        $conn->query($sql);
}

// Vista
require_once '../Vista/editar_miembros.php';

?>