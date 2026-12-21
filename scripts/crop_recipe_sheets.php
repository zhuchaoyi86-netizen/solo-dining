<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }



$projectDirectory = dirname(__DIR__);
$outputDirectory = $projectDirectory . '/uploads/recipes';

// Optionally use an external sheet directory without copying the originals into the repository.
$sourceDirectory = $argv[1] ?? $outputDirectory . '/sheets';
$sheets = [
    ['file' => 'recipes-01-10.png', 'start' => 1, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-11-20.png', 'start' => 11, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-21-30.png', 'start' => 21, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-31-35.png', 'start' => 31, 'columns' => 5, 'rows' => 1],
    ['file' => 'recipes-36-40.png', 'start' => 36, 'columns' => 5, 'rows' => 1],
    ['file' => 'recipes-41-50.png', 'start' => 41, 'columns' => 5, 'rows' => 2],
];

foreach ($sheets as $sheet) {
    $sourcePath = $sourceDirectory . '/' . $sheet['file'];
    $source = imagecreatefrompng($sourcePath);
    if ($source === false) {
        throw new RuntimeException("无法读取图集：{$sourcePath}");
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    $cellWidth = $sourceWidth / $sheet['columns'];
    $cellHeight = $sourceHeight / $sheet['rows'];

    for ($row = 0; $row < $sheet['rows']; $row++) {
        for ($column = 0; $column < $sheet['columns']; $column++) {
            $index = $row * $sheet['columns'] + $column;
            $pid = $sheet['start'] + $index;
            // Trim the sheet gutters. Keep the native pixel dimensions and aspect ratio.
            $inset = $sheet['start'] === 41 ? 15 : 11;
            $sourceX = (int)round($column * $cellWidth) + $inset;
            $sourceY = (int)round($row * $cellHeight) + $inset;
            $cropWidth = (int)round(($column + 1) * $cellWidth) - $inset - $sourceX;
            $cropHeight = (int)round(($row + 1) * $cellHeight) - $inset - $sourceY;
            $destination = imagecrop($source, [
                'x' => $sourceX, 'y' => $sourceY,
                'width' => $cropWidth, 'height' => $cropHeight,
            ]);
            if ($destination === false) {
                throw new RuntimeException("无法裁切菜品 {$pid}");
            }
            $outputPath = $outputDirectory . "/recipe-{$pid}.jpg";
            imagejpeg($destination, $outputPath, 90);
            imagedestroy($destination);
            echo "Created {$outputPath}\n";
        }
    }

    imagedestroy($source);
}
