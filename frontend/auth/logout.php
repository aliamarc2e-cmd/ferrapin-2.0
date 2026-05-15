<?php
require_once __DIR__ . '/../../backend/config/database.php';
$_SESSION = [];
session_destroy();
header('Location: ../index.php');
exit;
