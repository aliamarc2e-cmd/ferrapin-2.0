<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function isAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        echo json_encode(['error' => 'No autorizado']);
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        echo json_encode(['error' => 'Acceso denegado']);
        exit;
    }
}
