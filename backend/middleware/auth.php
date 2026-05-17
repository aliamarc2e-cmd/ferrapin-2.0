<?php
require_once __DIR__ . '/../config/session.php';

function verificarAuth() {
    if (!isLoggedIn()) {
        header('Location: /frontend/login.php');
        exit;
    }
}

function verificarAdmin() {
    verificarAuth();
    if (!isAdmin()) {
        header('Location: /frontend/index.php');
        exit;
    }
}
