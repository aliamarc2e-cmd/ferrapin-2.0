<?php
require_once __DIR__ . '/../config/database.php';

class DetallePedido {
    private $conn;
    private $table = 'detalle_pedido';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function agregar($pedido_id, $producto_id, $cantidad, $precio) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (pedido_id, producto_id, cantidad, precio)
             VALUES (:pedido_id, :producto_id, :cantidad, :precio)"
        );
        $stmt->bindParam(':pedido_id', $pedido_id);
        $stmt->bindParam(':producto_id', $producto_id);
        $stmt->bindParam(':cantidad', $cantidad);
        $stmt->bindParam(':precio', $precio);
        return $stmt->execute();
    }

    public function obtenerPorPedido($pedido_id) {
        $stmt = $this->conn->prepare(
            "SELECT dp.*, p.nombre, p.imagen
             FROM {$this->table} dp
             JOIN productos p ON dp.producto_id = p.id_producto
             WHERE dp.pedido_id = :pedido_id"
        );
        $stmt->bindParam(':pedido_id', $pedido_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
