<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }



require_once dirname(__DIR__) . '/config.php';

$outputDirectory = dirname(__DIR__) . '/uploads/maps/restaurants';
if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0775, true) && !is_dir($outputDirectory)) {
    throw new RuntimeException('无法创建地图图片目录');
}

function longitudeToTileX(float $longitude, int $zoom): float
{
    return ($longitude + 180.0) / 360.0 * (2 ** $zoom);
}

function latitudeToTileY(float $latitude, int $zoom): float
{
    $latitudeRadians = deg2rad($latitude);
    return (1.0 - asinh(tan($latitudeRadians)) / M_PI) / 2.0 * (2 ** $zoom);
}

function loadTile(int $x, int $y, int $zoom)
{
    $servers = [1, 2, 3, 4];
    foreach ($servers as $server) {
        $url = "https://webst0{$server}.is.autonavi.com/appmaptile?style=7&x={$x}&y={$y}&z={$zoom}";
        $context = stream_context_create([
            'http' => [
                'timeout' => 12,
                'header' => "User-Agent: Mozilla/5.0\r\nReferer: https://www.amap.com/\r\n",
            ],
        ]);
        $bytes = @file_get_contents($url, false, $context);
        if ($bytes !== false) {
            $image = @imagecreatefromstring($bytes);
            if ($image !== false) {
                return $image;
            }
        }
    }
    return false;
}

function drawMarker($image, string $name): void
{
    $centerX = (int)(imagesx($image) / 2);
    $centerY = (int)(imagesy($image) / 2);
    $orange = imagecolorallocate($image, 211, 126, 55);
    $darkOrange = imagecolorallocate($image, 157, 82, 29);
    $white = imagecolorallocate($image, 255, 255, 255);
    $shadow = imagecolorallocatealpha($image, 55, 35, 18, 80);

    imagefilledellipse($image, $centerX + 3, $centerY + 5, 38, 38, $shadow);
    imagefilledellipse($image, $centerX, $centerY, 38, 38, $orange);
    imageellipse($image, $centerX, $centerY, 38, 38, $darkOrange);
    imagefilledellipse($image, $centerX, $centerY, 12, 12, $white);

    $labelWidth = min(260, max(120, strlen($name) * 8 + 26));
    $labelX = $centerX - (int)($labelWidth / 2);
    $labelY = $centerY + 28;
    imagefilledrectangle($image, $labelX + 2, $labelY + 2, $labelX + $labelWidth + 2, $labelY + 28, $shadow);
    imagefilledrectangle($image, $labelX, $labelY, $labelX + $labelWidth, $labelY + 26, $white);
    imagestring($image, 3, $labelX + 10, $labelY + 6, 'YIRENSHI #' . $name, $darkOrange);
}

$restaurants = $pdo->query(
    'SELECT rid, r_name, longitude, latitude
     FROM restaurant
     WHERE longitude IS NOT NULL AND latitude IS NOT NULL
     ORDER BY rid'
)->fetchAll(PDO::FETCH_ASSOC);

$zoom = 16;
$tileSize = 256;
$canvasWidth = 768;
$canvasHeight = 512;

foreach ($restaurants as $restaurant) {
    $tileX = longitudeToTileX((float)$restaurant['longitude'], $zoom);
    $tileY = latitudeToTileY((float)$restaurant['latitude'], $zoom);
    $centerTileX = (int)floor($tileX);
    $centerTileY = (int)floor($tileY);

    $canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);
    $fallback = imagecolorallocate($canvas, 245, 239, 224);
    imagefill($canvas, 0, 0, $fallback);

    for ($offsetY = -1; $offsetY <= 1; $offsetY++) {
        for ($offsetX = -2; $offsetX <= 2; $offsetX++) {
            $x = $centerTileX + $offsetX;
            $y = $centerTileY + $offsetY;
            $tile = loadTile($x, $y, $zoom);
            if ($tile === false) {
                continue;
            }

            $pixelX = (int)(($offsetX + 2) * $tileSize - (($tileX - $centerTileX) * $tileSize) - 128);
            $pixelY = (int)(($offsetY + 1) * $tileSize - (($tileY - $centerTileY) * $tileSize));
            imagecopy($canvas, $tile, $pixelX, $pixelY, 0, 0, $tileSize, $tileSize);
            imagedestroy($tile);
        }
    }

    drawMarker($canvas, (string)$restaurant['rid']);
    $footerColor = imagecolorallocatealpha($canvas, 255, 255, 255, 28);
    $textColor = imagecolorallocate($canvas, 104, 81, 59);
    imagefilledrectangle($canvas, 0, $canvasHeight - 24, $canvasWidth, $canvasHeight, $footerColor);
    imagestring($canvas, 2, 12, $canvasHeight - 18, 'Gaode Map | Haidian District | Restaurant #' . $restaurant['rid'], $textColor);

    $path = $outputDirectory . '/restaurant-' . $restaurant['rid'] . '.jpg';
    imagejpeg($canvas, $path, 88);
    imagedestroy($canvas);
    echo "Generated {$path}\n";
}
