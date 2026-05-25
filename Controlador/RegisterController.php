<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// VALIDAR CONEXION
// ------------------------------------------------
if (!isset($pdo)) {

    header(
        "Location: ../Vista/register_admin.html?error=Error%20de%20conexion"
    );

    exit;
}

// ------------------------------------------------
// VALIDAR PETICION POST
// ------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ------------------------------------------------
    // OBTENER DATOS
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

    // ------------------------------------------------
    // ROL FIJO ADMIN
    // ------------------------------------------------
    $rol = 'admin';

    // ------------------------------------------------
    // VALIDAR CAMPOS VACIOS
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
            "Location: ../Vista/register_admin.html?error=Completa%20todos%20los%20campos"
        );

        exit;
    }

    // ------------------------------------------------
    // VALIDAR PASSWORD
    // ------------------------------------------------
    if (strlen($password) < 8) {

        header(
            "Location: ../Vista/register_admin.html?error=La%20contraseña%20debe%20tener%208%20caracteres"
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
                "Location: ../Vista/register_admin.html?error=Usuario%20o%20correo%20ya%20existe"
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
        // INSERTAR ADMINISTRADOR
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
        // REGISTRO EXITOSO
        // ------------------------------------------------
        if ($resultado) {

            header(
                "Location: ../Vista/login.html?success=Administrador%20registrado"
            );

            exit;

        } else {

            header(
                "Location: ../Vista/register_admin.html?error=Error%20al%20registrar"
            );

            exit;
        }

    } catch(PDOException $e) {

        header(
            "Location: ../Vista/register_admin.html?error=" .
            urlencode($e->getMessage())
        );

        exit;
    }
}

?>