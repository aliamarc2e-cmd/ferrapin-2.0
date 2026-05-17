<?php
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validarPassword($password) {
    return strlen($password) >= 8;
}

function validarTexto($texto, $min = 1, $max = 255) {
    $len = strlen(trim($texto));
    return $len >= $min && $len <= $max;
}

function validarPrecio($precio) {
    return is_numeric($precio) && $precio > 0;
}

function validarStock($stock) {
    return is_numeric($stock) && $stock >= 0;
}

function sanearEntrada($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function responderJSON($datos, $codigo = 200) {
    http_response_code($codigo);
    header('Content-Type: application/json');
    echo json_encode($datos);
    exit;
}
