<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'stats':
        $totalProductos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        $totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
        $totalPedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
        $ingresos = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado != 'cancelado'")->fetchColumn();
        echo json_encode(['success' => true, 'stats' => [
            'productos' => $totalProductos,
            'usuarios' => $totalUsuarios,
            'pedidos' => $totalPedidos,
            'ingresos' => $ingresos
        ]]);
        break;

    case 'products_list':
        $stmt = $pdo->query("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria ORDER BY p.nombre ASC");
        echo json_encode(['success' => true, 'productos' => $stmt->fetchAll()]);
        break;

    case 'product_add':
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = (float)$_POST['precio'];
        $stock = (int)$_POST['stock'];
        $categoria_id = (int)$_POST['categoria_id'];
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $categoria_id]);
        echo json_encode(['success' => true, 'message' => 'Producto anadido']);
        break;

    case 'product_delete':
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Producto eliminado']);
        break;

    case 'orders_list':
        $stmt = $pdo->query("SELECT p.*, u.nombre AS usuario_nombre, u.email FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id_usuario ORDER BY p.fecha DESC");
        echo json_encode(['success' => true, 'pedidos' => $stmt->fetchAll()]);
        break;

    case 'order_update':
        $id = (int)$_POST['id'];
        $estado = $_POST['estado'];
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
        $stmt->execute([$estado, $id]);
        echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
        break;

    case 'users_list':
        $stmt = $pdo->query("SELECT id_usuario, nombre, email, rol, created_at FROM usuarios ORDER BY created_at DESC");
        echo json_encode(['success' => true, 'usuarios' => $stmt->fetchAll()]);
        break;

    case 'categories':
        $stmt = $pdo->query("SELECT * FROM categorias");
        echo json_encode(['success' => true, 'categorias' => $stmt->fetchAll()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Accion no valida']);
}
