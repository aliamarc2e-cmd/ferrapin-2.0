<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Producto.php';

requireAdmin();

$producto = new Producto();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        $resultado = $producto->listarTodos();
        responderJSON($resultado);
        break;

    case 'POST':
        $nombre = sanearEntrada($_POST['nombre'] ?? '');
        $descripcion = sanearEntrada($_POST['descripcion'] ?? '');
        $precio = $_POST['precio'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $categoria_id = $_POST['categoria_id'] ?? null;

        if (!validarTexto($nombre, 1)) {
            responderJSON(['error' => 'Nombre requerido'], 400);
        }
        if (!validarPrecio($precio)) {
            responderJSON(['error' => 'Precio inválido'], 400);
        }
        if (!validarStock($stock)) {
            responderJSON(['error' => 'Stock inválido'], 400);
        }

        $datos = [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'stock' => $stock,
            'categoria_id' => $categoria_id,
            'imagen' => 'default.png'
        ];

        if ($producto->crear($datos)) {
            responderJSON(['mensaje' => 'Producto creado'], 201);
        }
        responderJSON(['error' => 'Error al crear'], 500);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id_producto'] ?? null;
        if (!$id) {
            responderJSON(['error' => 'ID requerido'], 400);
        }
        if ($producto->actualizar($input)) {
            responderJSON(['mensaje' => 'Producto actualizado']);
        }
        responderJSON(['error' => 'Error al actualizar'], 500);
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id_producto'] ?? null;
        if (!$id) {
            responderJSON(['error' => 'ID requerido'], 400);
        }
        if ($producto->eliminar($id)) {
            responderJSON(['mensaje' => 'Producto eliminado']);
        }
        responderJSON(['error' => 'Error al eliminar'], 500);
        break;

    default:
        responderJSON(['error' => 'Método no permitido'], 405);
}
