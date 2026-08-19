<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$source = imagecreatefrompng($root . '/control.mx/img/logocontrol.png');
if (!$source) {
    fwrite(STDERR, "No fue posible abrir el logotipo de Control.mx.\n");
    exit(1);
}

$size = 192;
$canvas = imagecreatetruecolor($size, $size);
$white = imagecolorallocate($canvas, 255, 255, 255);
imagefill($canvas, 0, 0, $white);

// El emblema ocupa aproximadamente los primeros 700 × 468 px del logotipo original.
$targetWidth = 160;
$targetHeight = (int) round(468 * ($targetWidth / 700));
$targetX = (int) round(($size - $targetWidth) / 2);
$targetY = (int) round(($size - $targetHeight) / 2);
imagecopyresampled($canvas, $source, $targetX, $targetY, 0, 0, $targetWidth, $targetHeight, 700, 468);
imagewebp($canvas, $root . '/control.mx/img/icon-control.webp', 90);

