<?php

session_start();

header(
    'Content-Type: application/json'
);

require_once '../Modelo/Conexion.php';

// =====================================================
// VALIDAR SESION
// =====================================================

if (

    !isset($_SESSION['id_usuario'])

) {

    echo json_encode([

        'success' => false

    ]);

    exit;
}

try {

    $usuario_id =
        $_SESSION['id_usuario'];

    // =====================================================
    // CONSULTA
    // =====================================================

    $sql =
        "
        SELECT

            prestamos.id,
            prestamos.fecha_devolucion,
            prestamos.estado,

            libros.title

        FROM prestamos

        INNER JOIN libros
        ON prestamos.libro_id = libros.id

        WHERE prestamos.usuario_id = :usuario_id

        ORDER BY prestamos.id DESC
        ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->bindParam(
        ':usuario_id',
        $usuario_id
    );

    $stmt->execute();

    $prestamos =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    echo json_encode([

        'success' => true,

        'prestamos' =>
            $prestamos

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>