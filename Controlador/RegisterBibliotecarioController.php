<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// VALIDAR CONEXION
// ------------------------------------------------
if (!isset($pdo)) {

    header(
        "Location: ../Vista/registrar_bibliotecario.html?error=Error%20de%20conexion"
    );

    exit;
}

// ------------------------------------------------
// VALIDAR POST
// ------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ------------------------------------------------
    // DATOS
    // ------------------------------------------------
    $nombre_completo =
        trim($_POST['nombre_completo']);

    $usuario =
        trim($_POST['usuario']);

    $password =
        trim($_POST['password']);

    $email =
        trim($_POST['email']);

    $telefono =
        trim($_POST['telefono']);

    $rol =
        'bibliotecario';

    // ------------------------------------------------
    // VALIDAR VACIOS
    // ------------------------------------------------
    if (

        empty($nombre_completo)
        ||
        empty($usuario)
        ||
        empty($password)
        ||
        empty($email)
        ||
        empty($telefono)

    ) {

        header(
            "Location: ../Vista/registrar_bibliotecario.html?error=Completa%20todos%20los%20campos"
        );

        exit;
    }

    try {

        // ------------------------------------------------
        // VALIDAR DUPLICADOS
        // ------------------------------------------------
        $stmt =
            $pdo->prepare(
                "
                SELECT *
                FROM usuarios
                WHERE usuario = :usuario
                OR email = :email
                "
            );

        $stmt->execute([

            ':usuario' =>
                $usuario,

            ':email' =>
                $email

        ]);

        $existe =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        // ------------------------------------------------
        // SI YA EXISTE
        // ------------------------------------------------
        if ($existe) {

            header(
                "Location: ../Vista/registrar_bibliotecario.html?error=Usuario%20o%20correo%20ya%20registrado"
            );

            exit;
        }

        // ------------------------------------------------
        // ENCRIPTAR PASSWORD
        // ------------------------------------------------
        $passwordHash =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        // ------------------------------------------------
        // INSERTAR
        // ------------------------------------------------
        $stmt =
            $pdo->prepare(
                "
                INSERT INTO usuarios
                (
                    nombre_completo,
                    usuario,
                    password,
                    email,
                    telefono,
                    rol
                )
                VALUES
                (
                    :nombre_completo,
                    :usuario,
                    :password,
                    :email,
                    :telefono,
                    :rol
                )
                "
            );

        $resultado =
            $stmt->execute([

                ':nombre_completo' =>
                    $nombre_completo,

                ':usuario' =>
                    $usuario,

                ':password' =>
                    $passwordHash,

                ':email' =>
                    $email,

                ':telefono' =>
                    $telefono,

                ':rol' =>
                    $rol

            ]);

        // ------------------------------------------------
        // EXITO
        // ------------------------------------------------
        if ($resultado) {

            header(
                "Location: ../Vista/registrar_bibliotecario.html?success=1"
            );

            exit;

        } else {

            header(
                "Location: ../Vista/registrar_bibliotecario.html?error=Error%20al%20registrar"
            );

            exit;
        }

    } catch(PDOException $e) {

        header(
            "Location: ../Vista/registrar_bibliotecario.html?error=" .
            urlencode($e->getMessage())
        );

        exit;
    }
}
?>