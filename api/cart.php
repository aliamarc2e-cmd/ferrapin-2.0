<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión.']);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $producto_id = (int)($_POST['producto_id'] ?? 0);
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$producto_id]);
        $producto = $stmt->fetch();

        if (!$producto) {
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado.']);
            exit;
        }

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        if (isset($_SESSION['carrito'][$producto_id])) {
            $_SESSION['carrito'][$producto_id]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$producto_id] = [
                'id' => $producto['id_producto'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'imagen' => $producto['imagen'],
                'cantidad' => $cantidad
            ];
        }

        echo json_encode(['success' => true, 'message' => 'Producto añadido al carrito.', 'cart_count' => count($_SESSION['carrito'])]);
        break;

    case 'update':
        $producto_id = (int)($_POST['producto_id'] ?? 0);
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        if (isset($_SESSION['carrito'][$producto_id])) {
            $_SESSION['carrito'][$producto_id]['cantidad'] = $cantidad;
            echo json_encode(['success' => true, 'message' => 'Carrito actualizado.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado en el carrito.']);
        }
        break;

    case 'remove':
        $producto_id = (int)($_POST['producto_id'] ?? 0);
        if (isset($_SESSION['carrito'][$producto_id])) {
            unset($_SESSION['carrito'][$producto_id]);
            echo json_encode(['success' => true, 'message' => 'Producto eliminado del carrito.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Producto no encontrado en el carrito.']);
        }
        break;

    case 'get':
        $carrito = $_SESSION['carrito'] ?? [];
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        echo json_encode([
            'success' => true,
            'items' => array_values($carrito),
            'total' => number_format($total, 2),
            'count' => count($carrito)
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
