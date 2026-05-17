<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Usuario.php';

requireLogin();

$usuario = new Usuario();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $datos = $usuario->obtenerPorId($_SESSION['usuario_id']);
    responderJSON($datos);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    $nombre = sanearEntrada($input['nombre'] ?? '');
    $email = sanearEntrada($input['email'] ?? '');

    if (!validarTexto($nombre, 2)) {
        responderJSON(['error' => 'El nombre debe tener al menos 2 caracteres'], 400);
    }
    if (!validarEmail($email)) {
        responderJSON(['error' => 'Correo electrónico no válido'], 400);
    }

    if ($usuario->actualizar($_SESSION['usuario_id'], $nombre, $email)) {
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_email'] = $email;
        responderJSON(['mensaje' => 'Perfil actualizado']);
    }
    responderJSON(['error' => 'Error al actualizar'], 500);
}

responderJSON(['error' => 'Método no permitido'], 405);
