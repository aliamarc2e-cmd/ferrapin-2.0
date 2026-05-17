<?php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $conn;
    private $table = 'usuarios';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function registrar($nombre, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nombre, email, password) VALUES (:nombre, :email, :password)"
        );
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        return $stmt->execute();
    }

    public function emailExiste($email) {
        $stmt = $this->conn->prepare("SELECT id_usuario FROM {$this->table} WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch();
        if ($usuario && password_verify($password, $usuario['password'])) {
            return $usuario;
        }
        return false;
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT id_usuario, nombre, email, rol FROM {$this->table} WHERE id_usuario = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function actualizar($id, $nombre, $email) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET nombre = :nombre, email = :email WHERE id_usuario = :id"
        );
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        return $stmt->execute();
    }

    public function cambiarPassword($id, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET password = :password WHERE id_usuario = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':password', $hash);
        return $stmt->execute();
    }

    public function listarTodos() {
        $stmt = $this->conn->query("SELECT id_usuario, nombre, email, rol, created_at FROM {$this->table} ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
