<?php

include '../Modelo/Conexion.php';

session_start();

// ------------------------------------------------
// SI YA INICIO SESION
// ------------------------------------------------

// Usuario
if (isset($_SESSION['usuario'])) {

    header('Location: usuario_menu.html');

    exit;
}

// Admin
if (
    isset($_SESSION['rol'])
    &&
    $_SESSION['rol'] === 'admin'
) {

    header('Location: menu.html');

    exit;
}

// ------------------------------------------------
// MENSAJE
// ------------------------------------------------
$mensaje = "";

// ------------------------------------------------
// LOGIN
// ------------------------------------------------
if (

    $_SERVER['REQUEST_METHOD'] == 'POST'
    &&
    isset($_POST['login_usuario'])

) {

    // ------------------------------------------------
    // DATOS
    // ------------------------------------------------
    $usuario =
        trim($_POST['usuario']);

    $password =
        trim($_POST['password']);

    // ------------------------------------------------
    // VALIDAR VACIOS
    // ------------------------------------------------
    if (

        empty($usuario)
        ||
        empty($password)

    ) {

        header(
            'Location: ../Vista/login_usuario.html?error=Completa%20todos%20los%20campos'
        );

        exit;
    }

    try {

        // ------------------------------------------------
        // BUSCAR USUARIO
        // ------------------------------------------------
        $sql = "

            SELECT
                id,
                nombre_completo,
                usuario,
                password,
                rol

            FROM usuarios

            WHERE usuario = :usuario

        ";

        $stmt =
            $pdo->prepare($sql);

        $stmt->bindParam(
            ':usuario',
            $usuario
        );

        $stmt->execute();

        $user =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        // ------------------------------------------------
        // VALIDAR LOGIN
        // ------------------------------------------------
        if (

            $user
            &&
            password_verify(
                $password,
                $user['password']
            )

        ) {

            // ------------------------------------------------
            // SESIONES
            // ------------------------------------------------
            $_SESSION['id_usuario'] =
                $user['id'];

            $_SESSION['usuario'] =
                $user['usuario'];

            $_SESSION['nombre_usuario'] =
                $user['nombre_completo'];

            $_SESSION['rol'] =
                $user['rol'];

            // ------------------------------------------------
            // REDIRECCION
            // ------------------------------------------------
            header(
                'Location: usuario_menu.html'
            );

            exit;

        } else {

            header(
                'Location: ../Vista/login_usuario.html?error=Usuario%20o%20contraseña%20incorrectos'
            );

            exit;
        }

    } catch (PDOException $e) {

        header(
            'Location: ../Vista/login_usuario.html?error=' .
            urlencode($e->getMessage())
        );

        exit;
    }
}

?>