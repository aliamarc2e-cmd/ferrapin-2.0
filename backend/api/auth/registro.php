<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../helpers/validacion.php';
require_once __DIR__ . '/../../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJSON(['error' => 'Método no permitido'], 405);
}

$nombre = sanearEntrada($_POST['nombre'] ?? '');
$email = sanearEntrada($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!validarTexto($nombre, 2)) {
    responderJSON(['error' => 'El nombre debe tener al menos 2 caracteres'], 400);
}
if (!validarEmail($email)) {
    responderJSON(['error' => 'Correo electrónico no válido'], 400);
}
if (!validarPassword($password)) {
    responderJSON(['error' => 'La contraseña debe tener al menos 8 caracteres'], 400);
}

$usuario = new Usuario();
if ($usuario->emailExiste($email)) {
    responderJSON(['error' => 'Usuario ya registrado'], 409);
}

if ($usuario->registrar($nombre, $email, $password)) {
    responderJSON(['mensaje' => 'Registro exitoso'], 201);
} else {
    responderJSON(['error' => 'Error al registrar usuario'], 500);
}
