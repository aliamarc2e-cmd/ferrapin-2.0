<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../config/session.php';

$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

responderJSON([
    'carrito' => $carrito,
    'total' => number_format($total, 2)
]);
