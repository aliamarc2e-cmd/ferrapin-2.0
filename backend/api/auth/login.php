<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$email = sanearEntrada($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!validarEmail($email)) {
    responderJSON(['error' => 'Correo electrónico no válido'], 400);
}

$usuario = new Usuario();
$resultado = $usuario->login($email, $password);

if ($resultado) {
    $_SESSION['usuario_id'] = $resultado['id_usuario'];
    $_SESSION['usuario_nombre'] = $resultado['nombre'];
    $_SESSION['usuario_email'] = $resultado['email'];
    $_SESSION['usuario_rol'] = $resultado['rol'];
    responderJSON([
        'mensaje' => 'Inicio de sesión exitoso',
        'usuario' => [
            'id' => $resultado['id_usuario'],
            'nombre' => $resultado['nombre'],
            'rol' => $resultado['rol']
        ]
    ]);
} else {
    responderJSON(['error' => 'Credenciales incorrectas'], 401);
}
