<?php

session_start();

require_once '../Modelo/Libro.php';

// Validar sesión
if (!isset($_SESSION['usuario'])) {

    header('Location: ../login.php');
    exit;
}

// Instancia del modelo
$libroModel = new Libro();

$message = "";
$messageType = "";

// Carpeta de imágenes
$uploadDir = "../Assets/uploads/covers/";

// Crear carpeta si no existe
if (!is_dir($uploadDir)) {

    mkdir($uploadDir, 0777, true);
}

// Registrar libro
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $cover_path = '';

    // Validar imagen
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {

        $fileName = basename($_FILES['cover_image']['name']);

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];

        // Validar extensión
        if (in_array($fileExt, $allowedTypes)) {

            $newFileName = uniqid('cover_') . '.' . $fileExt;

            $uploadFile = $uploadDir . $newFileName;

            // Subir imagen
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadFile)) {

                $cover_path = $uploadFile;

            } else {

                $message = "Error al subir imagen";
                $messageType = "error";
            }

        } else {

            $message = "Formato no permitido";
            $messageType = "error";
        }
    }

    // Registrar datos
    if ($messageType !== 'error') {

        $datos = [

            'title' => htmlspecialchars($_POST['title']),
            'author' => htmlspecialchars($_POST['author']),
            'edit' => htmlspecialchars($_POST['edit']),
            'isbn' => htmlspecialchars($_POST['isbn']),
            'codigo' => htmlspecialchars($_POST['codigo']),
            'nums' => (int)$_POST['nums'],
            'cover_image' => $cover_path
        ];

        // Guardar libro
        if ($libroModel->registrar($datos)) {

            $message = "Libro registrado correctamente";
            $messageType = "success";

        } else {

            $message = "Error al registrar libro";
            $messageType = "error";
        }
    }
}

// Obtener libros recientes
$books = $libroModel->obtenerUltimos();

// Cargar vista
require_once '../Vista/agregar_libro.php';

?>