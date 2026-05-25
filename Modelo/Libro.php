<?php

require_once 'Conexion.php';

class Libro {

    private $conexion;

    public function __construct() {

        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    // Registrar libro
    public function registrar($datos) {

        $sql = "INSERT INTO libros
        (
            title,
            author,
            edit,
            isbn,
            codigo,
            nums,
            cover_image
        )
        VALUES
        (
            :title,
            :author,
            :edit,
            :isbn,
            :codigo,
            :nums,
            :cover_image
        )";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([

            ':title' => $datos['title'],
            ':author' => $datos['author'],
            ':edit' => $datos['edit'],
            ':isbn' => $datos['isbn'],
            ':codigo' => $datos['codigo'],
            ':nums' => $datos['nums'],
            ':cover_image' => $datos['cover_image']
        ]);
    }

    // Obtener últimos libros
    public function obtenerUltimos() {

        $sql = "SELECT * FROM libros ORDER BY id DESC LIMIT 5";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>