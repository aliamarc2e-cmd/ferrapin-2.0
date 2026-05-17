<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$producto_id = $input['producto_id'] ?? null;
$cantidad = (int)($input['cantidad'] ?? 0);

if (!$producto_id) {
    responderJSON(['error' => 'Datos inválidos'], 400);
}

if (!isset($_SESSION['carrito'])) {
    responderJSON(['error' => 'Carrito vacío'], 400);
}

if ($cantidad <= 0) {
    $_SESSION['carrito'] = array_values(array_filter($_SESSION['carrito'], function ($p) use ($producto_id) {
        return $p['id_producto'] != $producto_id;
    }));
} else {
    foreach ($_SESSION['carrito'] as &$prod) {
        if ($prod['id_producto'] == $producto_id) {
            $prod['cantidad'] = $cantidad;
            break;
        }
    }
}

responderJSON([
    'mensaje' => 'Carrito actualizado',
    'carrito' => $_SESSION['carrito']
]);
