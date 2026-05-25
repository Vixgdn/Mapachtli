<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// JSON
// ------------------------------------------------
header(
    'Content-Type: application/json'
);

// ------------------------------------------------
// OBTENER DATOS
// ------------------------------------------------
$data =
    json_decode(
        file_get_contents(
            "php://input"
        ),
        true
    );

$id =
    $data['id'];

try {

    // ------------------------------------------------
    // DELETE
    // ------------------------------------------------
    $sql = "

        DELETE FROM usuarios
        WHERE id = :id
        AND rol = 'bibliotecario'

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute([

        ':id' =>
            $id

    ]);

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode([

        'success' => true,

        'mensaje' =>
            'Bibliotecario eliminado correctamente'
    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()
    ]);
}
?>