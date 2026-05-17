<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../config/session.php';

$_SESSION = [];
session_destroy();
responderJSON(['mensaje' => 'Sesión cerrada']);
