<?php
require_once __DIR__ . '/../config/database.php';

class Categoria {
    private $conn;
    private $table = 'categorias';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function listarTodas() {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY nombre");
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_categoria = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
}
