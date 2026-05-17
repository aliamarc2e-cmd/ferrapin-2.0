<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Pedido.php';
require_once __DIR__ . '/../../models/DetallePedido.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$carrito = $_SESSION['carrito'] ?? [];
if (empty($carrito)) {
    responderJSON(['error' => 'El carrito está vacío'], 400);
}

$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$pedido = new Pedido();
$detalle = new DetallePedido();

try {
    $pedido_id = $pedido->crear($_SESSION['usuario_id'], $total);

    foreach ($carrito as $item) {
        $detalle->agregar($pedido_id, $item['id_producto'], $item['cantidad'], $item['precio']);
    }

    unset($_SESSION['carrito']);

    responderJSON([
        'mensaje' => 'Pedido realizado con éxito',
        'pedido_id' => $pedido_id
    ], 201);
} catch (Exception $e) {
    responderJSON(['error' => 'Error al crear el pedido: ' . $e->getMessage()], 500);
}
