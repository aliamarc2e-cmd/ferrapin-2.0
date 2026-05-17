<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../models/Producto.php';

$termino = $_GET['q'] ?? '';
if (empty(trim($termino))) {
    responderJSON(['error' => 'Término de búsqueda requerido'], 400);
}

$producto = new Producto();
$resultado = $producto->buscar($termino);
responderJSON($resultado);
