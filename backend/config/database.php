<?php
class Database {
    private $db_path;
    private $conn;

    public function getConnection() {
        if ($this->conn) return $this->conn;

        $this->db_path = __DIR__ . '/../../data/ferrapin.db';

        $dir = dirname($this->db_path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $is_new = !file_exists($this->db_path);

        try {
            $this->conn = new PDO("sqlite:{$this->db_path}");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("PRAGMA journal_mode=WAL");
            $this->conn->exec("PRAGMA foreign_keys=ON");

            if ($is_new) {
                $this->initializeDatabase();
            }
        } catch (PDOException $e) {
            echo json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]);
            exit;
        }
        return $this->conn;
    }

    private function initializeDatabase() {
        $schema = file_get_contents(__DIR__ . '/../database/schema_sqlite.sql');
        $this->conn->exec($schema);
    }
}
