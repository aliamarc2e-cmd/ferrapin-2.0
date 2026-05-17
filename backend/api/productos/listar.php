<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../models/Producto.php';

$producto = new Producto();
$destacados = isset($_GET['destacados']);
$resultado = $destacados ? $producto->listarDestacados() : $producto->listarTodos();
responderJSON($resultado);
