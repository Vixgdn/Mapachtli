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
// VALIDAR ROL
// =====================================================

if (

    $_SESSION['rol'] !== 'bibliotecario'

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
                'Bibliotecario no encontrado'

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
    // DEVOLUCIONES
    // =================================================

    $sqlDevoluciones =
        "
        SELECT COUNT(*) AS total
        FROM prestamos
        WHERE estado = 'devuelto'
        ";

    $stmtDevoluciones =
        $pdo->query(
            $sqlDevoluciones
        );

    $totalDevoluciones =
        $stmtDevoluciones->fetch(
            PDO::FETCH_ASSOC
        );

    // =================================================
    // RESPUESTA
    // =================================================

    echo json_encode([

        'success' => true,

        // =============================================
        // USER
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

            'prestamos' =>
                $totalPrestamos['total'],

            'reservas' =>
                $totalReservas['total'],

            'devoluciones' =>
                $totalDevoluciones['total']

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