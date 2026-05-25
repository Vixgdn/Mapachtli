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

require_once '../Modelo/Conexion.php';

// Estados
$status_message = "";
$status_type = "";

// Carpeta uploads
$uploadDir =
    '../Assets/uploads/covers/';

// Crear carpeta
if (!is_dir($uploadDir)) {

    mkdir($uploadDir, 0777, true);
}

// EDITAR LIBRO
if (
    $_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_POST['edit_book_id'])
) {

    $bookId =
        (int)$_POST['edit_book_id'];

    $title =
        $conn->real_escape_string(
            $_POST['title']
        );

    $author =
        $conn->real_escape_string(
            $_POST['author']
        );

    $edit =
        $conn->real_escape_string(
            $_POST['edit']
        );

    $isbn =
        $conn->real_escape_string(
            $_POST['isbn']
        );

    $codigo =
        $conn->real_escape_string(
            $_POST['codigo']
        );

    $nums =
        intval($_POST['nums']);

    // Imagen
    $sql_image_part = "";

    if (
        isset($_FILES['cover_image']) &&
        $_FILES['cover_image']['error'] == 0
    ) {

        $fileName =
            basename(
                $_FILES['cover_image']['name']
            );

        $fileExt =
            strtolower(
                pathinfo(
                    $fileName,
                    PATHINFO_EXTENSION
                )
            );

        $allowedTypes =
            ['jpg', 'jpeg', 'png', 'webp'];

        if (
            in_array(
                $fileExt,
                $allowedTypes
            )
        ) {

            $newFileName =
                uniqid('cover_') .
                '.' .
                $fileExt;

            $dest_path =
                $uploadDir .
                $newFileName;

            if (
                move_uploaded_file(
                    $_FILES['cover_image']['tmp_name'],
                    $dest_path
                )
            ) {

                $safe_path =
                    $conn->real_escape_string(
                        $dest_path
                    );

                $sql_image_part =
                    ", cover_image='$safe_path'";

            } else {

                $status_message =
                    "Error al subir imagen";

                $status_type =
                    "error";
            }

        } else {

            $status_message =
                "Formato inválido";

            $status_type =
                "error";
        }
    }

    // UPDATE
    if ($status_type !== "error") {

        $sql = "
            UPDATE libros
            SET
                title='$title',
                author='$author',
                edit='$edit',
                isbn='$isbn',
                codigo='$codigo',
                nums='$nums'
                $sql_image_part
            WHERE id='$bookId'
        ";

        if ($conn->query($sql) === TRUE) {

            $status_message =
                "Libro actualizado";

            $status_type =
                "success";

        } else {

            $status_message =
                "Error BD";

            $status_type =
                "error";
        }
    }
}

// BUSQUEDA
$searchQuery = '';

if (isset($_GET['search'])) {

    $searchQuery =
        $conn->real_escape_string(
            $_GET['search']
        );
}

// CONSULTA
$sql = "
    SELECT *
    FROM libros
    WHERE
        title LIKE '%$searchQuery%'
        OR author LIKE '%$searchQuery%'
        OR codigo LIKE '%$searchQuery%'
    ORDER BY id DESC
";

$result = $conn->query($sql);

$books = [];

if (
    $result &&
    $result->num_rows > 0
) {

    while (
        $row =
        $result->fetch_assoc()
    ) {

        $books[] = $row;
    }
}

// Vista
require_once '../Vista/gestion_libros.php';

?>