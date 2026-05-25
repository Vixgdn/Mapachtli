<?php

include '../Modelo/Conexion.php';

session_start();

// =====================================================
// LOGIN
// =====================================================

if (

    $_SERVER['REQUEST_METHOD'] == 'POST'
    &&
    isset($_POST['login'])

) {

    // =====================================================
    // DATOS
    // =====================================================

    $usuario =
        trim(
            $_POST['usuario']
        );

    $password =
        trim(
            $_POST['password']
        );

    // =====================================================
    // VALIDAR VACIOS
    // =====================================================

    if (

        empty($usuario)
        ||
        empty($password)

    ) {

        header(

            'Location: ../Vista/login.html?error=Completa%20todos%20los%20campos'

        );

        exit;
    }

    try {

        // =====================================================
        // BUSCAR USUARIO
        // =====================================================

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

        // =====================================================
        // VALIDAR PASSWORD
        // =====================================================

        if (

            $user
            &&
            password_verify(
                $password,
                $user['password']
            )

        ) {

            // =====================================================
            // SESIONES
            // =====================================================

            $_SESSION['id_usuario'] =
                $user['id'];

            $_SESSION['usuario'] =
                $user['usuario'];

            $_SESSION['nombre_usuario'] =
                $user['nombre_completo'];

            $_SESSION['rol'] =
                $user['rol'];

            // =====================================================
            // REDIRECCIONES POR ROL
            // =====================================================

            switch (

                $user['rol']

            ) {

                // =================================================
                // ADMIN
                // =================================================

                case 'admin':

                    header(
                        'Location: ../Vista/admin.html'
                    );

                    exit;

                // =================================================
                // BIBLIOTECARIO
                // =================================================

                case 'bibliotecario':

                    header(
                        'Location: ../Vista/menu.html'
                    );

                    exit;

                // =================================================
                // USUARIO
                // =================================================

                case 'usuario':

                    header(
                        'Location: ../Vista/menu_usuario.html'
                    );

                    exit;

                // =================================================
                // ROL INVALIDO
                // =================================================

                default:

                    header(

                        'Location: ../Vista/login.html?error=Rol%20no%20válido'

                    );

                    exit;
            }

        } else {

            // =====================================================
            // ERROR LOGIN
            // =====================================================

            header(

                'Location: ../Vista/login.html?error=Usuario%20o%20contraseña%20incorrectos'

            );

            exit;
        }

    } catch (PDOException $e) {

        // =====================================================
        // ERROR SQL
        // =====================================================

        header(

            'Location: ../Vista/login.html?error=' .
            urlencode(
                $e->getMessage()
            )

        );

        exit;
    }
}

?>