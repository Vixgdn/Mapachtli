<?php

require_once '../Modelo/Conexion.php';

// Datos POST
$usuario_id =
    $_POST['usuario_id'];

$libro_id =
    $_POST['libro_id'];

$fecha_prestamo =
    $_POST['fecha_prestamo'];

$fecha_devolucion =
    $_POST['fecha_devolucion'];

// ------------------------------------------------
// VALIDAR LIMITE PRESTAMOS
// ------------------------------------------------
$sql_prestamos_usuario = "
    SELECT COUNT(*) AS total_prestamos
    FROM prestamos
    WHERE
        usuario_id = ?
        AND fecha_devolucion IS NULL
";

$stmt =
    $conn->prepare(
        $sql_prestamos_usuario
    );

$stmt->bind_param(
    "i",
    $usuario_id
);

$stmt->execute();

$stmt->bind_result(
    $total_prestamos
);

$stmt->fetch();

$stmt->close();

// Limite 3 libros
if ($total_prestamos >= 3) {

    echo
        "El usuario ya tiene 3 préstamos activos.";

    exit;
}

// ------------------------------------------------
// VALIDAR STOCK LIBRO
// ------------------------------------------------
$sql_libro = "
    SELECT nums
    FROM libros
    WHERE id = ?
";

$stmt =
    $conn->prepare(
        $sql_libro
    );

$stmt->bind_param(
    "i",
    $libro_id
);

$stmt->execute();

$stmt->bind_result(
    $nums
);

$stmt->fetch();

$stmt->close();

// Sin stock
if ($nums <= 0) {

    echo
        "No hay ejemplares disponibles.";

    exit;
}

// ------------------------------------------------
// INSERTAR PRESTAMO
// ------------------------------------------------
$sql_insertar_prestamo = "
    INSERT INTO prestamos
    (
        usuario_id,
        libro_id,
        fecha_prestamo,
        fecha_devolucion
    )
    VALUES (?, ?, ?, ?)
";

$stmt =
    $conn->prepare(
        $sql_insertar_prestamo
    );

$stmt->bind_param(
    "iiss",
    $usuario_id,
    $libro_id,
    $fecha_prestamo,
    $fecha_devolucion
);

$stmt->execute();

$stmt->close();

// ------------------------------------------------
// ACTUALIZAR STOCK
// ------------------------------------------------
$sql_actualizar_libro = "
    UPDATE libros
    SET nums = nums - 1
    WHERE id = ?
";

$stmt =
    $conn->prepare(
        $sql_actualizar_libro
    );

$stmt->bind_param(
    "i",
    $libro_id
);

$stmt->execute();

$stmt->close();

// ------------------------------------------------
// RESPUESTA
// ------------------------------------------------
echo
    "Préstamo realizado con éxito.";

$conn->close();

?>