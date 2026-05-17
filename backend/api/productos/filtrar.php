<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../models/Producto.php';

if (!isset($_GET['categoria_id'])) {
    responderJSON(['error' => 'ID de categoría requerido'], 400);
}

$producto = new Producto();
$resultado = $producto->filtrarPorCategoria($_GET['categoria_id']);
responderJSON($resultado);
