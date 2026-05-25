<?php

session_start();

header('Content-Type: application/json');

require_once '../Modelo/Conexion.php';

// =====================================================
// VALIDAR LOGIN
// =====================================================

if (

    !isset($_SESSION['id_usuario'])

) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            'Debes iniciar sesión.'

    ]);

    exit;
}

// =====================================================
// DATOS
// =====================================================

$usuario_id =
    $_SESSION['id_usuario'];

$libro_id =
    $_POST['libro_id'] ?? null;

// =====================================================
// VALIDAR
// =====================================================

if (!$libro_id) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            'Libro inválido.'

    ]);

    exit;
}

try {

    // =====================================================
    // VALIDAR LIBRO
    // =====================================================

    $stmt =
        $pdo->prepare(
            "
            SELECT *
            FROM libros
            WHERE id = ?
            "
        );

    $stmt->execute([

        $libro_id

    ]);

    $libro =
        $stmt->fetch();

    if (!$libro) {

        echo json_encode([

            'success' => false,

            'mensaje' =>
                'Libro no encontrado.'

        ]);

        exit;
    }

    // =====================================================
    // VALIDAR DUPLICADOS
    // =====================================================

    $stmt =
        $pdo->prepare(
            "
            SELECT *
            FROM reservas
            WHERE usuario_id = ?
            AND libro_id = ?
            "
        );

    $stmt->execute([

        $usuario_id,
        $libro_id

    ]);

    if (

        $stmt->rowCount() > 0

    ) {

        echo json_encode([

            'success' => false,

            'mensaje' =>
                'Ya reservaste este libro.'

        ]);

        exit;
    }

    // =====================================================
    // INSERTAR RESERVA
    // =====================================================

    $stmt =
        $pdo->prepare(
            "
            INSERT INTO reservas
            (
                usuario_id,
                libro_id
            )
            VALUES
            (
                ?,
                ?
            )
            "
        );

    $stmt->execute([

        $usuario_id,
        $libro_id

    ]);

    // =====================================================
    // RESPUESTA
    // =====================================================

    echo json_encode([

        'success' => true,

        'mensaje' =>
            '📚 Reserva realizada correctamente.'

    ]);

} catch(Exception $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>