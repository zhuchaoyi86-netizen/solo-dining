<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }



$projectDirectory = dirname(__DIR__);
$outputDirectory = $projectDirectory . '/uploads/recipes';

$sheets = [
    ['file' => 'recipes-01-10.png', 'start' => 1, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-11-20.png', 'start' => 11, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-21-30.png', 'start' => 21, 'columns' => 5, 'rows' => 2],
    ['file' => 'recipes-31-35.png', 'start' => 31, 'columns' => 5, 'rows' => 1],
    ['file' => 'recipes-36-40.png', 'start' => 36, 'columns' => 5, 'rows' => 1],
    ['file' => 'recipes-41-50.png', 'start' => 41, 'columns' => 5, 'rows' => 2],
];

foreach ($sheets as $sheet) {
    $sourcePath = $outputDirectory . '/sheets/' . $sheet['file'];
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
            $sourceX = (int)round($column * $cellWidth) + 4;
            $sourceY = (int)round($row * $cellHeight) + 4;
            $cropWidth = (int)round($cellWidth) - 8;
            $cropHeight = (int)round($cellHeight) - 8;

            $destination = imagecreatetruecolor(800, 560);
            imagecopyresampled(
                $destination,
                $source,
                0,
                0,
                $sourceX,
                $sourceY,
                800,
                560,
                $cropWidth,
                $cropHeight
            );

            $outputPath = $outputDirectory . "/recipe-{$pid}.jpg";
            imagejpeg($destination, $outputPath, 90);
            imagedestroy($destination);
            echo "Created {$outputPath}\n";
        }
    }

    imagedestroy($source);
}
