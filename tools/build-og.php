<?php
declare(strict_types=1);

if ($argc !== 3) {
    fwrite(STDERR, "Uso: php tools/build-og.php fondo.png salida.webp\n");
    exit(2);
}

[$script, $backgroundPath, $outputPath] = $argv;
$logoPath = dirname(__DIR__) . '/asx.mx/img/logoasx.png';
$fontBold = '/System/Library/Fonts/Supplemental/Arial Bold.ttf';
$fontRegular = '/System/Library/Fonts/Supplemental/Arial.ttf';

$background = imagecreatefrompng($backgroundPath);
$logo = imagecreatefrompng($logoPath);
if (!$background || !$logo) {
    fwrite(STDERR, "No fue posible abrir los recursos de imagen.\n");
    exit(1);
}

$canvasWidth = 1200;
$canvasHeight = 630;
$canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);
imagealphablending($canvas, true);
imagesavealpha($canvas, true);

$sourceWidth = imagesx($background);
$sourceHeight = imagesy($background);
$sourceRatio = $sourceWidth / $sourceHeight;
$targetRatio = $canvasWidth / $canvasHeight;
if ($sourceRatio > $targetRatio) {
    $cropHeight = $sourceHeight;
    $cropWidth = (int) round($sourceHeight * $targetRatio);
    $sourceX = (int) round(($sourceWidth - $cropWidth) / 2);
    $sourceY = 0;
} else {
    $cropWidth = $sourceWidth;
    $cropHeight = (int) round($sourceWidth / $targetRatio);
    $sourceX = 0;
    $sourceY = (int) round(($sourceHeight - $cropHeight) / 2);
}
imagecopyresampled($canvas, $background, 0, 0, $sourceX, $sourceY, $canvasWidth, $canvasHeight, $cropWidth, $cropHeight);

$logoWidth = 188;
$logoHeight = (int) round(imagesy($logo) * ($logoWidth / imagesx($logo)));
imagecopyresampled($canvas, $logo, 82, 72, 0, 0, $logoWidth, $logoHeight, imagesx($logo), imagesy($logo));

$navy = imagecolorallocate($canvas, 11, 46, 102);
$blue = imagecolorallocate($canvas, 21, 101, 216);
$muted = imagecolorallocate($canvas, 73, 91, 120);
imagettftext($canvas, 53, 0, 82, 260, $navy, $fontBold, 'Negocios mexicanos,');
imagettftext($canvas, 53, 0, 82, 330, $blue, $fontBold, 'más cerca.');
imagettftext($canvas, 24, 0, 84, 400, $muted, $fontRegular, 'Encuentra. Conecta. Crece.');

imagewebp($canvas, $outputPath, 88);
