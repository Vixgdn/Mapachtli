<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// JSON
// ------------------------------------------------
header(
    'Content-Type: application/json'
);

try {

    // ------------------------------------------------
    // CONSULTA
    // ------------------------------------------------
    $sql = "

        SELECT
            id,
            nombre_completo,
            usuario,
            email,
            telefono,
            rol
        FROM usuarios
        WHERE rol = 'bibliotecario'
        ORDER BY id DESC

    ";

    $stmt =
        $pdo->prepare($sql);

    $stmt->execute();

    $bibliotecarios =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    // ------------------------------------------------
    // RESPUESTA
    // ------------------------------------------------
    echo json_encode(
        $bibliotecarios
    );

} catch(PDOException $e) {

    echo json_encode([

        'error' =>
            $e->getMessage()
    ]);
}
?>