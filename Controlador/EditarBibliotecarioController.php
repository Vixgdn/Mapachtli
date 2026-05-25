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

$nombre_completo =
    $data['nombre_completo'];

$usuario =
    $data['usuario'];

$email =
    $data['email'];

$telefono =
    $data['telefono'];

try {

    // ------------------------------------------------
    // UPDATE
    // ------------------------------------------------
    $sql = "

        UPDATE usuarios
        SET

            nombre_completo = :nombre_completo,
            usuario = :usuario,
            email = :email,
            telefono = :telefono

        WHERE id = :id
        AND rol = 'bibliotecario'

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute([

        ':nombre_completo' =>
            $nombre_completo,

        ':usuario' =>
            $usuario,

        ':email' =>
            $email,

        ':telefono' =>
            $telefono,

        ':id' =>
            $id

    ]);

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode([

        'success' => true,

        'mensaje' =>
            'Bibliotecario actualizado correctamente'
    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()
    ]);
}
?>