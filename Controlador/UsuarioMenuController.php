<?php

// =====================================================
// NO CACHE
// =====================================================

header(
    "Cache-Control: no-cache, no-store, must-revalidate"
);

header(
    "Pragma: no-cache"
);

header(
    "Expires: 0"
);

// =====================================================
// SESION
// =====================================================

session_start();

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
// VALIDAR SESION
// =====================================================

if (

    !isset($_SESSION['id_usuario'])
    ||
    !isset($_SESSION['usuario'])
    ||
    !isset($_SESSION['rol'])

) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            'Sesión no válida'

    ]);

    exit;
}

// =====================================================
// VALIDAR ROL USUARIO
// =====================================================

if (

    $_SESSION['rol'] !== 'usuario'

) {

    session_destroy();

    echo json_encode([

        'success' => false,

        'mensaje' =>
            'Acceso denegado'

    ]);

    exit;
}

// =====================================================
// VARIABLES
// =====================================================

$id_usuario =
    $_SESSION['id_usuario'];

$nombre_usuario =
    $_SESSION['nombre_usuario'];

$usuario =
    $_SESSION['usuario'];

// =====================================================
// OBTENER USUARIO
// =====================================================

try {

    $sqlUsuario =
        "
        SELECT
            id,
            usuario,
            nombre_completo,
            rol
        FROM usuarios
        WHERE id = :id
        ";

    $stmtUsuario =
        $pdo->prepare(
            $sqlUsuario
        );

    $stmtUsuario->execute([

        ':id' =>
            $id_usuario

    ]);

    $usuarioData =
        $stmtUsuario->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // NO EXISTE
    // =================================================

    if (!$usuarioData) {

        session_destroy();

        echo json_encode([

            'success' => false,

            'mensaje' =>
                'Usuario no encontrado'

        ]);

        exit;
    }

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);

    exit;
}

// =====================================================
// OBTENER LIBROS
// =====================================================

try {

    $sqlLibros =
        "
        SELECT
            id,
            title,
            author,
            edit,
            isbn,
            codigo,
            nums,
            cover_image
        FROM libros
        ORDER BY title ASC
        ";

    $stmtLibros =
        $pdo->query(
            $sqlLibros
        );

    $libros =
        $stmtLibros->fetchAll(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // RESPUESTA
    // =================================================

    echo json_encode([

        'success' => true,

        // =============================================
        // USUARIO
        // =============================================

        'usuario' => [

            'id' =>
                $usuarioData['id'],

            'usuario' =>
                $usuarioData['usuario'],

            'nombre' =>
                $usuarioData['nombre_completo'],

            'rol' =>
                $usuarioData['rol']

        ],

        // =============================================
        // LIBROS
        // =============================================

        'libros' =>
            $libros

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>