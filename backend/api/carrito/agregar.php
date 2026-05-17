<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Producto.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$producto_id = $_POST['producto_id'] ?? null;
$cantidad = (int)($_POST['cantidad'] ?? 1);

if (!$producto_id || $cantidad < 1) {
    responderJSON(['error' => 'Datos inválidos'], 400);
}

$producto = new Producto();
$item = $producto->obtenerPorId($producto_id);

if (!$item) {
    responderJSON(['error' => 'Producto no encontrado'], 404);
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$encontrado = false;
foreach ($_SESSION['carrito'] as &$prod) {
    if ($prod['id_producto'] == $producto_id) {
        $prod['cantidad'] += $cantidad;
        $encontrado = true;
        break;
    }
}

if (!$encontrado) {
    $_SESSION['carrito'][] = [
        'id_producto' => $item['id_producto'],
        'nombre' => $item['nombre'],
        'precio' => $item['precio'],
        'imagen' => $item['imagen'],
        'cantidad' => $cantidad
    ];
}

responderJSON([
    'mensaje' => 'Producto añadido al carrito',
    'carrito' => $_SESSION['carrito']
]);
