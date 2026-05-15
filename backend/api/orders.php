<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'history':
        if (!isset($_SESSION['usuario_id'])) {
            echo json_encode(['success' => false, 'message' => 'No autenticado']);
            exit;
        }
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC");
        $stmt->execute([$_SESSION['usuario_id']]);
        $pedidos = $stmt->fetchAll();

        foreach ($pedidos as &$pedido) {
            $stmtDet = $pdo->prepare("SELECT dp.*, p.nombre FROM detalle_pedido dp JOIN productos p ON dp.producto_id = p.id_producto WHERE dp.pedido_id = ?");
            $stmtDet->execute([$pedido['id_pedido']]);
            $pedido['detalles'] = $stmtDet->fetchAll();
        }

        echo json_encode(['success' => true, 'pedidos' => $pedidos]);
        break;

    case 'detail':
        if (!isset($_SESSION['usuario_id'])) {
            echo json_encode(['success' => false, 'message' => 'No autenticado']);
            exit;
        }
        $pedido_id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_pedido = ? AND usuario_id = ?");
        $stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
        $pedido = $stmt->fetch();

        if (!$pedido) {
            echo json_encode(['success' => false, 'message' => 'Pedido no encontrado']);
            exit;
        }

        $stmtDet = $pdo->prepare("SELECT dp.*, p.nombre FROM detalle_pedido dp JOIN productos p ON dp.producto_id = p.id_producto WHERE dp.pedido_id = ?");
        $stmtDet->execute([$pedido_id]);
        $pedido['detalles'] = $stmtDet->fetchAll();

        echo json_encode(['success' => true, 'pedido' => $pedido]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Accion no valida']);
}
