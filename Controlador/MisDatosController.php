<?php

session_start();

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// VALIDAR SESION
// ------------------------------------------------
if (!isset($_SESSION['id_usuario'])) {

    echo json_encode([
        'error' => 'No autorizado'
    ]);

    exit;
}

// ------------------------------------------------
// ID USUARIO
// ------------------------------------------------
$usuario_id =
    $_SESSION['id_usuario'];

try {

    // ------------------------------------------------
    // CONSULTA
    // ------------------------------------------------
    $stmt =
        $pdo->prepare(
            "
            SELECT
                nombre_completo,
                usuario,
                email,
                telefono,
                rol
            FROM usuarios
            WHERE id = ?
            "
        );

    $stmt->execute([
        $usuario_id
    ]);

    $usuario =
        $stmt->fetch(
            PDO::FETCH_ASSOC
        );

    // ------------------------------------------------
    // JSON
    // ------------------------------------------------
    header(
        'Content-Type: application/json'
    );

    echo json_encode($usuario);

} catch(Exception $e) {

    echo json_encode([

        'error' =>
            $e->getMessage()
    ]);
}
?>