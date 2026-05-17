<?php
require_once __DIR__ . '/../../helpers/cors.php';
require_once __DIR__ . '/../../models/Categoria.php';

$categoria = new Categoria();
$resultado = $categoria->listarTodas();
responderJSON($resultado);
