<?php
require_once __DIR__ . '/../config/database.php';

class Producto {
    private $conn;
    private $table = 'productos';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function listarTodos() {
        $stmt = $this->conn->query(
            "SELECT p.*, c.nombre AS categoria
             FROM {$this->table} p
             JOIN categorias c ON p.categoria_id = c.id_categoria
             ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function listarDestacados($limite = 4) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.nombre AS categoria
             FROM {$this->table} p
             JOIN categorias c ON p.categoria_id = c.id_categoria
             ORDER BY p.created_at DESC LIMIT :limite"
        );
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.nombre AS categoria
             FROM {$this->table} p
             JOIN categorias c ON p.categoria_id = c.id_categoria
             WHERE p.id_producto = :id"
        );
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function buscar($termino) {
        $termino = "%{$termino}%";
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.nombre AS categoria
             FROM {$this->table} p
             JOIN categorias c ON p.categoria_id = c.id_categoria
             WHERE p.nombre LIKE :termino OR p.descripcion LIKE :termino
             ORDER BY p.nombre"
        );
        $stmt->bindParam(':termino', $termino);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function filtrarPorCategoria($categoria_id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.nombre AS categoria
             FROM {$this->table} p
             JOIN categorias c ON p.categoria_id = c.id_categoria
             WHERE p.categoria_id = :categoria_id
             ORDER BY p.nombre"
        );
        $stmt->bindParam(':categoria_id', $categoria_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function crear($datos) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nombre, descripcion, precio, stock, categoria_id, imagen)
             VALUES (:nombre, :descripcion, :precio, :stock, :categoria_id, :imagen)"
        );
        return $stmt->execute($datos);
    }

    public function actualizar($datos) {
        $sql = "UPDATE {$this->table} SET
                nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                stock = :stock,
                categoria_id = :categoria_id";
        if (isset($datos['imagen'])) {
            $sql .= ", imagen = :imagen";
        }
        $sql .= " WHERE id_producto = :id_producto";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($datos);
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_producto = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
