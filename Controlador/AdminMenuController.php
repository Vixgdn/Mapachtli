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
// VALIDAR ADMIN
// =====================================================

if (

    $_SESSION['rol'] !== 'admin'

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
// OBTENER ADMIN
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
                'Administrador no encontrado'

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
// ESTADISTICAS
// =====================================================

try {

    // =================================================
    // LIBROS
    // =================================================

    $sqlLibros =
        "
        SELECT COUNT(*) AS total
        FROM libros
        ";

    $stmtLibros =
        $pdo->query(
            $sqlLibros
        );

    $totalLibros =
        $stmtLibros->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // USUARIOS
    // =================================================

    $sqlUsuarios =
        "
        SELECT COUNT(*) AS total
        FROM usuarios
        WHERE rol = 'usuario'
        ";

    $stmtUsuarios =
        $pdo->query(
            $sqlUsuarios
        );

    $totalUsuarios =
        $stmtUsuarios->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // PRESTAMOS
    // =================================================

    $sqlPrestamos =
        "
        SELECT COUNT(*) AS total
        FROM prestamos
        WHERE estado = 'prestado'
        ";

    $stmtPrestamos =
        $pdo->query(
            $sqlPrestamos
        );

    $totalPrestamos =
        $stmtPrestamos->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // RESERVAS
    // =================================================

    $sqlReservas =
        "
        SELECT COUNT(*) AS total
        FROM reservas
        ";

    $stmtReservas =
        $pdo->query(
            $sqlReservas
        );

    $totalReservas =
        $stmtReservas->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // RESPUESTA
    // =================================================

    echo json_encode([

        'success' => true,

        // =============================================
        // ADMIN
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
        // DASHBOARD
        // =============================================

        'dashboard' => [

            'libros' =>
                $totalLibros['total'],

            'usuarios' =>
                $totalUsuarios['total'],

            'prestamos' =>
                $totalPrestamos['total'],

            'reservas' =>
                $totalReservas['total']

        ]

    ]);

} catch(PDOException $e) {

    echo json_encode([

        'success' => false,

        'mensaje' =>
            $e->getMessage()

    ]);
}
?>