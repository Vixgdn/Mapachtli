<?php

require_once '../Modelo/Conexion.php';

// ------------------------------------------------
// VARIABLES
// ------------------------------------------------
$message = "";

$name = "";
$email = "";
$phone = "";
$address = "";
$age = "";
$photo = "";

// ------------------------------------------------
// REGISTRO
// ------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name =
        $_POST['userName'];

    $email =
        $_POST['userEmail'];

    $phone =
        $_POST['userPhone'];

    $address =
        $_POST['userAddress'];

    $age =
        $_POST['userAge'];

    // ------------------------------------------------
    // FOTO
    // ------------------------------------------------
    if (
        isset($_FILES['userPhoto']) &&
        $_FILES['userPhoto']['tmp_name']
    ) {

        $photo =
            addslashes(
                file_get_contents(
                    $_FILES['userPhoto']['tmp_name']
                )
            );
    }

    // ------------------------------------------------
    // INSERTAR
    // ------------------------------------------------
    $sql =
        "
        INSERT INTO usuarios_biblioteca
        (
            nombre,
            email,
            telefono,
            direccion,
            edad,
            foto
        )
        VALUES
        (
            '$name',
            '$email',
            '$phone',
            '$address',
            '$age',
            '$photo'
        )
        ";

    // Ejecutar
    if ($conn->query($sql) === TRUE) {

        $message =
            "Registro exitoso";

    } else {

        $message =
            "Error: "
            .
            $conn->error;
    }

    $conn->close();
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/registro_biblioteca.html';

?>