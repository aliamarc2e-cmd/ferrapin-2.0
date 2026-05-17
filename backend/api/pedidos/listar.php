<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Pedido.php';
require_once __DIR__ . '/../../models/DetallePedido.php';

requireLogin();

$pedido = new Pedido();
$detalle = new DetallePedido();

$pedidos = $pedido->listarPorUsuario($_SESSION['usuario_id']);

foreach ($pedidos as &$p) {
    $p['productos'] = $detalle->obtenerPorPedido($p['id_pedido']);
}

responderJSON($pedidos);
