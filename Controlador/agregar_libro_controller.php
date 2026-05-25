<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

header('Content-Type: application/json');

require_once '../Modelo/Conexion.php';

// =====================================================
// DEBUG
// =====================================================

if (!$pdo) {

    echo json_encode([

        'success' => false,

        'mensaje' => 'Error conexión BD'

    ]);

    exit;
}

// =====================================================
// POST
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // =================================================
        // DATOS
        // =================================================

        $title =
            $_POST['title'] ?? '';

        $author =
            $_POST['author'] ?? '';

        $edit =
            $_POST['edit'] ?? '';

        $isbn =
            $_POST['isbn'] ?? '';

        $codigo =
            $_POST['codigo'] ?? '';

        $nums =
            $_POST['nums'] ?? '';

        // =================================================
        // IMAGEN
        // =================================================

        $cover_image = '';

        if (

            isset($_FILES['cover_image'])

        ) {

            $cover_image =
                $_FILES['cover_image']['name'];

            // CREAR CARPETA
            if (

                !file_exists(
                    "../Assets/img/libros/"
                )

            ) {

                mkdir(
                    "../Assets/img/libros/",
                    0777,
                    true
                );
            }

            move_uploaded_file(

                $_FILES['cover_image']['tmp_name'],

                "../Assets/img/libros/" .
                $cover_image
            );
        }

        // =================================================
        // SQL
        // =================================================

        $sql = "

            INSERT INTO libros
            (
                title,
                author,
                edit,
                isbn,
                codigo,
                nums,
                cover_image
            )

            VALUES
            (
                :title,
                :author,
                :edit,
                :isbn,
                :codigo,
                :nums,
                :cover_image
            )

        ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':title' =>
                $title,

            ':author' =>
                $author,

            ':edit' =>
                $edit,

            ':isbn' =>
                $isbn,

            ':codigo' =>
                $codigo,

            ':nums' =>
                $nums,

            ':cover_image' =>
                $cover_image

        ]);

        echo json_encode([

            'success' => true,

            'mensaje' =>
                'Libro guardado'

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
// GET LIBROS
// =====================================================

try {

    $sql =
        "SELECT * FROM libros ORDER BY id DESC";

    $stmt =
        $pdo->query($sql);

    $books =
        $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([

        'success' => true,

        'books' =>
            $books

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>