<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Pedido.php';
require_once __DIR__ . '/../../models/DetallePedido.php';

requireAdmin();

$pedido = new Pedido();
$detalle = new DetallePedido();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $pedidos = $pedido->listarTodos();
        foreach ($pedidos as &$p) {
            $p['productos'] = $detalle->obtenerPorPedido($p['id_pedido']);
        }
        responderJSON($pedidos);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id_pedido'] ?? null;
        $estado = $input['estado'] ?? null;

        if (!$id || !$estado) {
            responderJSON(['error' => 'Datos inválidos'], 400);
        }

        if ($pedido->actualizarEstado($id, $estado)) {
            responderJSON(['mensaje' => 'Estado del pedido actualizado']);
        }
        responderJSON(['error' => 'Error al actualizar'], 500);
        break;

    default:
        responderJSON(['error' => 'Método no permitido'], 405);
}
