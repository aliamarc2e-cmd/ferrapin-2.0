<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$producto_id = $input['producto_id'] ?? null;

if (!$producto_id) {
    responderJSON(['error' => 'ID de producto requerido'], 400);
}

if (!isset($_SESSION['carrito'])) {
    responderJSON(['error' => 'Carrito vacío'], 400);
}

$_SESSION['carrito'] = array_values(array_filter($_SESSION['carrito'], function ($p) use ($producto_id) {
    return $p['id_producto'] != $producto_id;
}));

responderJSON([
    'mensaje' => 'Producto eliminado del carrito',
    'carrito' => $_SESSION['carrito']
]);
