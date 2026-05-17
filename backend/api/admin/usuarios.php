<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Usuario.php';

requireAdmin();

$usuario = new Usuario();
$resultado = $usuario->listarTodos();
responderJSON($resultado);
