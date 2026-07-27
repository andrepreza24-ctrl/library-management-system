<?php
require_once 'Database.php';
require_once 'Libro.php';
require_once 'Usuario.php';
require_once 'Prestamo.php';

class Biblioteca {
    private $db;
    private $conn;

    public function __construct() {
        // Inicializar conexión a base de datos
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function agregarLibro(Libro $libro) {
        // 1- le decimos donde vamos a guardar los datos
        $sql = "INSERT INTO libros (titulo, autor, isbn, cantidad)
                VALUES (:titulo, :autor, :isbn, :cantidad)";
        // 2- preparar la consulta
        $stmt = $this->conn->prepare($sql);

        // 3. Conectamos cada marcador con su valor real, usando los GETTERS del objeto Libro
        return $stmt->execute([
            ':titulo'   => $libro->getTitulo(),
            ':autor'    => $libro->getAutor(),
            ':isbn'     => $libro->getIsbn(),
            ':cantidad' => $libro->getCantidad()
        ]);
    }

    public function editarLibro($id, $nuevosDatos) {
        $sql = "UPDATE libros
                SET titulo = :titulo, autor = :autor, isbn = :isbn, cantidad = :cantidad
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':titulo'   => $nuevosDatos['titulo'],
            ':autor'    => $nuevosDatos['autor'],
            ':isbn'     => $nuevosDatos['isbn'],
            ':cantidad' => $nuevosDatos['cantidad']
        ]);
    }

    public function eliminarLibro($id) {
        $sql = "DELETE FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function obtenerLibros() {
        $sql = "SELECT * FROM libros";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarLibro($id) {
        $sql = "SELECT * FROM libros WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function agregarUsuario(Usuario $usuario) {
        $sql = "INSERT INTO usuarios (nombre, email, telefono)
                VALUES (:nombre, :email, :telefono)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nombre'   => $usuario->getNombre(),
            ':email'    => $usuario->getEmail(),
            ':telefono' => $usuario->getTelefono()
        ]);
    }

    public function editarUsuario($id, $nuevosDatos) {
        $sql = "UPDATE usuarios
                SET nombre = :nombre, email = :email, telefono = :telefono
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':nombre'   => $nuevosDatos['nombre'],
            ':email'    => $nuevosDatos['email'],
            ':telefono' => $nuevosDatos['telefono']
        ]);
    }

public function eliminarUsuario($id) {
    // verificamos si el usuario tiene prestamos asociados (activos o históricos)
    $sqlCheck = "SELECT COUNT(*) as total FROM prestamos WHERE usuario_id = :id";
    $stmtCheck = $this->conn->prepare($sqlCheck);
    $stmtCheck->execute([':id' => $id]);
    $resultado = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($resultado['total'] > 0) {
        // si tiene prestamos asociados: no lo dejamos eliminar
        return false;
    }

    $sql = "DELETE FROM usuarios WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([':id' => $id]);
}

    public function obtenerUsuarios() {
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function prestarLibro($libro_id, $usuario_id) {
        // Antes de prestar, verificamos que el libro exista y tenga stock disponible
        $libro = $this->buscarLibro($libro_id);
        if (!$libro || $libro['cantidad'] <= 0) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            $sqlPrestamo = "INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, estado)
                            VALUES (:libro_id, :usuario_id, NOW(), 'activo')";
            $stmtPrestamo = $this->conn->prepare($sqlPrestamo);
            $stmtPrestamo->execute([
                ':libro_id'   => $libro_id,
                ':usuario_id' => $usuario_id
            ]);

            $sqlStock = "UPDATE libros SET cantidad = cantidad - 1 WHERE id = :id";
            $stmtStock = $this->conn->prepare($sqlStock);
            $stmtStock->execute([':id' => $libro_id]);

            // Si ambas operaciones salieron bien, confirmamos los cambios de forma definitiva
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            // Si algo falló a medio camino, deshacemos TODO (ninguna de las dos queda aplicada)
            $this->conn->rollBack();
            return false;
        }
    }

    public function devolverLibro($prestamo_id) {
        // Buscamos el préstamo activo para saber a qué libro pertenece
        $sqlBuscar = "SELECT libro_id FROM prestamos WHERE id = :id AND estado = 'activo'";
        $stmtBuscar = $this->conn->prepare($sqlBuscar);
        $stmtBuscar->execute([':id' => $prestamo_id]);
        $prestamo = $stmtBuscar->fetch(PDO::FETCH_ASSOC);

        if (!$prestamo) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            $sqlDevolucion = "UPDATE prestamos
                              SET estado = 'devuelto', fecha_devolucion = NOW()
                              WHERE id = :id";
            $stmtDevolucion = $this->conn->prepare($sqlDevolucion);
            $stmtDevolucion->execute([':id' => $prestamo_id]);

            $sqlStock = "UPDATE libros SET cantidad = cantidad + 1 WHERE id = :id";
            $stmtStock = $this->conn->prepare($sqlStock);
            $stmtStock->execute([':id' => $prestamo['libro_id']]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function obtenerPrestamosActivos() {
        $sql = "SELECT p.id, l.titulo AS libro, u.nombre AS usuario, p.fecha_prestamo
                FROM prestamos p
                INNER JOIN libros l ON p.libro_id = l.id
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.estado = 'activo'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}