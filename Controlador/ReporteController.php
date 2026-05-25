<?php

session_start();

require_once '../Modelo/Conexion.php';
$conexion = new Conexion();

$pdo = $conexion->conectar();

// ------------------------------------------------
// VALIDAR SESION
// ------------------------------------------------
if (!isset($_SESSION['id_usuario'])) {

    header('Location: login_usuario.php');

    exit;
}

// ------------------------------------------------
// VARIABLES
// ------------------------------------------------
$usuario_id =
    $_SESSION['id_usuario'];

$usuario_sesion_nombre =
    $_SESSION['nombre_usuario'];

$mensaje_accion = "";

$comision_renovacion =
    50.00;

// ------------------------------------------------
// DEVOLVER LIBRO
// ------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD']
        === 'POST' &&
    isset($_POST['devolver_prestamo_id'])
) {

    $prestamo_id =
        intval(
            $_POST['devolver_prestamo_id']
        );

    $libro_id_devuelto =
        intval(
            $_POST['libro_id_devuelto']
        );

    $pdo->beginTransaction();

    try {

        // Eliminar préstamo
        $stmt =
            $pdo->prepare(
                "
                DELETE FROM prestamos
                WHERE
                    id = ?
                    AND usuario_id = ?
                "
            );

        $stmt->execute([
            $prestamo_id,
            $usuario_id
        ]);

        // Devolver stock
        $pdo->prepare(
            "
            UPDATE libros
            SET nums = nums + 1
            WHERE id = ?
            "
        )->execute([
            $libro_id_devuelto
        ]);

        $pdo->commit();

        $mensaje_accion =
            "Libro devuelto correctamente.";

    } catch (Exception $e) {

        $pdo->rollBack();

        $mensaje_accion =
            "Error al devolver.";
    }
}

// ------------------------------------------------
// RENOVAR PRESTAMO
// ------------------------------------------------
if (
    $_SERVER['REQUEST_METHOD']
        === 'POST' &&
    isset($_POST['renovar_prestamo_id'])
) {

    $prestamo_id =
        intval(
            $_POST['renovar_prestamo_id']
        );

    $mensaje_cobro = "";

    $pdo->beginTransaction();

    try {

        // Usuario
        $stmt_usuario =
            $pdo->prepare(
                "
                SELECT
                    adeudo,
                    banco_tarjeta
                FROM usuarios_biblioteca
                WHERE id = ?
                FOR UPDATE
                "
            );

        $stmt_usuario->execute([
            $usuario_id
        ]);

        $usuario =
            $stmt_usuario->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$usuario) {

            throw new Exception(
                "Usuario no encontrado."
            );
        }

        // Adeudo
        if (
            ($usuario['adeudo'] ?? 0)
            > 0
        ) {

            // Sin tarjeta
            if (
                empty(
                    $usuario['banco_tarjeta']
                )
            ) {

                throw new Exception(
                    "Registra forma de pago."
                );
            }

            $nueva_deuda =
                $usuario['adeudo']
                -
                $comision_renovacion;

            if ($nueva_deuda < 0) {

                $nueva_deuda = 0;
            }

            // Actualizar deuda
            $pdo->prepare(
                "
                UPDATE usuarios_biblioteca
                SET adeudo = ?
                WHERE id = ?
                "
            )->execute([
                $nueva_deuda,
                $usuario_id
            ]);

            $mensaje_cobro =
                " Comisión aplicada.";
        }

        // Renovar
        $sql_renovar =
            "
            UPDATE prestamos
            SET fecha_prestamo = NOW()
            WHERE
                id = ?
                AND usuario_id = ?
            ";

        $pdo->prepare(
            $sql_renovar
        )->execute([
            $prestamo_id,
            $usuario_id
        ]);

        $pdo->commit();

        $mensaje_accion =
            "Libro renovado." .
            $mensaje_cobro;

    } catch (Exception $e) {

        $pdo->rollBack();

        $mensaje_accion =
            "Error: " .
            $e->getMessage();
    }
}

// ------------------------------------------------
// OBTENER PRESTAMOS
// ------------------------------------------------
try {

    $sql_prestados =
        "
        SELECT
            p.id AS prestamo_id,
            p.fecha_prestamo,

            l.id AS libro_id,
            l.title,
            l.author

        FROM libros l

        INNER JOIN prestamos p
            ON l.id = p.libro_id

        WHERE p.usuario_id = :usuario_id

        ORDER BY
            p.fecha_prestamo ASC
        ";

    $stmt_prestados =
        $pdo->prepare(
            $sql_prestados
        );

    $stmt_prestados->bindParam(
        ':usuario_id',
        $usuario_id,
        PDO::PARAM_INT
    );

    $stmt_prestados->execute();

    $libros_prestados =
        $stmt_prestados->fetchAll(
            PDO::FETCH_ASSOC
        );

} catch (PDOException $e) {

    $mensaje_error_prestamos =
        "Error:
        " . $e->getMessage();
}

// ------------------------------------------------
// VISTA
// ------------------------------------------------
require_once '../Vista/reporte.html';

?>