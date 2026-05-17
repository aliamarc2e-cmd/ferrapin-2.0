<?php
$nombre = $_GET['nombre'] ?? 'Producto';
$categoria = $_GET['categoria'] ?? 'Ferretería';
$w = 400;
$h = 300;

$colores = [
    [52, 152, 219],   // azul
    [231, 76, 60],    // rojo
    [46, 204, 113],   // verde
    [155, 89, 182],   // morado
    [243, 156, 18],   // naranja
    [52, 73, 94],     // gris oscuro
    [230, 126, 34],   // naranja oscuro
    [22, 160, 133],   // verde turquesa
];

$colorIdx = crc32($nombre) % count($colores);
$color = $colores[$colorIdx];

$img = imagecreatetruecolor($w, $h);
$bg = imagecolorallocate($img, $color[0], $color[1], $color[2]);
imagefill($img, 0, 0, $bg);

$white = imagecolorallocate($img, 255, 255, 255);
$light = imagecolorallocatealpha($img, 255, 255, 255, 60);

// icono simple (herramienta)
$cx = $w / 2;
$cy = $h / 2 - 20;
$r = 50;
imagefilledellipse($img, $cx, $cy, $r, $r, $light);
imagefilledrectangle($img, $cx - 5, $cy - 55, $cx + 5, $cy + 55, $light);
imagefilledrectangle($img, $cx - 30, $cy + 30, $cx + 30, $cy + 40, $light);

// nombre del producto
$nombre = mb_convert_encoding($nombre, 'UTF-8', 'UTF-8');
$fontSize = max(12, min(24, 480 / max(strlen($nombre), 1)));
$fontFile = 'C:/Windows/Fonts/Arial.ttf';
if (file_exists($fontFile)) {
    $box = imagettfbbox($fontSize, 0, $fontFile, $nombre);
    $tw = $box[2] - $box[0];
    $tx = ($w - $tw) / 2;
    imagettftext($img, $fontSize, 0, $tx, $h - 40, $white, $fontFile, $nombre);
} else {
    $len = strlen($nombre) * 9;
    $tx = ($w - $len) / 2;
    imagestring($img, 5, $tx, $h - 50, $nombre, $white);
}

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');
imagepng($img);
imagedestroy($img);
