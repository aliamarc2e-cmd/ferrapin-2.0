<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $categoria_id = $_GET['categoria'] ?? '';
        $busqueda = trim($_GET['busqueda'] ?? '');
        $precio_min = $_GET['precio_min'] ?? '';
        $precio_max = $_GET['precio_max'] ?? '';

        $sql = "SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria WHERE 1=1";
        $params = [];

        if ($categoria_id !== '') {
            $sql .= " AND p.categoria_id = ?";
            $params[] = (int)$categoria_id;
        }
        if ($busqueda !== '') {
            $sql .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ?)";
            $params[] = "%$busqueda%";
            $params[] = "%$busqueda%";
        }
        if ($precio_min !== '') {
            $sql .= " AND p.precio >= ?";
            $params[] = (float)$precio_min;
        }
        if ($precio_max !== '') {
            $sql .= " AND p.precio <= ?";
            $params[] = (float)$precio_max;
        }

        $sql .= " ORDER BY p.nombre ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $productos = $stmt->fetchAll();

        echo json_encode(['success' => true, 'productos' => $productos]);
        break;

    case 'detail':
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria WHERE p.id_producto = ?");
        $stmt->execute([$id]);
        $producto = $stmt->fetch();

        if ($producto) {
            echo json_encode(['success' => true, 'producto' => $producto]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        }
        break;

    case 'categories':
        $stmt = $pdo->query("SELECT * FROM categorias");
        $categorias = $stmt->fetchAll();
        echo json_encode(['success' => true, 'categorias' => $categorias]);
        break;

    case 'featured':
        $stmt = $pdo->query("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id_categoria ORDER BY p.created_at DESC LIMIT 6");
        $productos = $stmt->fetchAll();
        echo json_encode(['success' => true, 'productos' => $productos]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Accion no valida']);
}
