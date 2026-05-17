<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../models/Producto.php';

if (!isset($_GET['id'])) {
    responderJSON(['error' => 'ID de producto requerido'], 400);
}

$producto = new Producto();
$resultado = $producto->obtenerPorId($_GET['id']);

if ($resultado) {
    responderJSON($resultado);
} else {
    responderJSON(['error' => 'Producto no encontrado'], 404);
}
