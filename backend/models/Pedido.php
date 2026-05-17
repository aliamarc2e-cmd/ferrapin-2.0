<?php
require_once __DIR__ . '/../config/database.php';

class Pedido {
    private $conn;
    private $table = 'pedidos';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function crear($usuario_id, $total) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (usuario_id, total) VALUES (:usuario_id, :total)"
        );
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':total', $total);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, u.nombre AS usuario_nombre
             FROM {$this->table} p
             JOIN usuarios u ON p.usuario_id = u.id_usuario
             WHERE p.id_pedido = :id"
        );
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function listarPorUsuario($usuario_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE usuario_id = :usuario_id ORDER BY fecha DESC"
        );
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listarTodos() {
        $stmt = $this->conn->query(
            "SELECT p.*, u.nombre AS usuario_nombre
             FROM {$this->table} p
             JOIN usuarios u ON p.usuario_id = u.id_usuario
             ORDER BY p.fecha DESC"
        );
        return $stmt->fetchAll();
    }

    public function actualizarEstado($id, $estado) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET estado = :estado WHERE id_pedido = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':estado', $estado);
        return $stmt->execute();
    }
}
