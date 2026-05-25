<?php

// =====================================================
// ERRORES
// =====================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =====================================================
// JSON
// =====================================================

header(
    'Content-Type: application/json'
);

// =====================================================
// CONEXION
// =====================================================

require_once '../Modelo/Conexion.php';

// =====================================================
// EDITAR LIBRO
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_POST['accion'])
    &&
    $_POST['accion'] === 'editar'

) {

    try {

        // =================================================
        // DATOS
        // =================================================

        $id =
            $_POST['edit_book_id'];

        $title =
            $_POST['title'];

        $author =
            $_POST['author'];

        $edit =
            $_POST['edit'];

        $isbn =
            $_POST['isbn'];

        $codigo =
            $_POST['codigo'];

        $nums =
            $_POST['nums'];

        // =================================================
        // SQL
        // =================================================

        $sql =
            "
            UPDATE libros
            SET
                title = :title,
                author = :author,
                edit = :edit,
                isbn = :isbn,
                codigo = :codigo,
                nums = :nums
            WHERE id = :id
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

            ':id' =>
                $id

        ]);

        // =================================================
        // RESPUESTA
        // =================================================

        echo json_encode([

            'success' => true,

            'mensaje' =>
                'Libro actualizado'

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
// ELIMINAR LIBRO
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_POST['accion'])
    &&
    $_POST['accion'] === 'eliminar'

) {

    try {

        // =================================================
        // ID
        // =================================================

        $id =
            $_POST['id'];

        // =================================================
        // ELIMINAR
        // =================================================

        $sql =
            "
            DELETE FROM libros
            WHERE id = :id
            ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->execute([

            ':id' =>
                $id

        ]);

        // =================================================
        // RESPUESTA
        // =================================================

        echo json_encode([

            'success' => true,

            'mensaje' =>
                'Libro eliminado'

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
// OBTENER LIBROS
// =====================================================

try {

    // =================================================
    // SQL
    // =================================================

    $sql =
        "
        SELECT *
        FROM libros
        ORDER BY id DESC
        ";

    $stmt =
        $pdo->query($sql);

    $books =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // RESPUESTA
    // =================================================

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