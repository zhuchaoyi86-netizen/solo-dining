<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }



require_once dirname(__DIR__) . '/config.php';

$columns = [];
foreach ($pdo->query('SHOW COLUMNS FROM restaurant') as $column) {
    $columns[$column['Field']] = true;
}

if (!isset($columns['longitude'])) {
    $pdo->exec('ALTER TABLE restaurant ADD COLUMN longitude DECIMAL(10,6) NULL AFTER address');
}
if (!isset($columns['latitude'])) {
    $pdo->exec('ALTER TABLE restaurant ADD COLUMN latitude DECIMAL(10,6) NULL AFTER longitude');
}

// 依据数据库中的道路描述，为每条记录设置海淀区内不同的近似展示坐标。
$coordinates = [
    1 => [116.320520, 39.991860],
    2 => [116.351240, 39.986410],
    3 => [116.349880, 39.985720],
    4 => [116.347960, 39.987150],
    5 => [116.338810, 39.992180],
    6 => [116.336950, 39.991470],
    7 => [116.354220, 39.983640],
    8 => [116.345730, 39.986820],
    9 => [116.342610, 39.996230],
    10 => [116.334780, 39.989760],
    11 => [116.352840, 39.982910],
    12 => [116.332920, 39.988430],
    13 => [116.356110, 39.984730],
    14 => [116.340260, 39.990580],
    15 => [116.337620, 39.993310],
    16 => [116.335410, 39.992620],
    17 => [116.339570, 39.994060],
    18 => [116.341120, 39.991960],
    19 => [116.343480, 39.990910],
    20 => [116.350930, 39.981860],
    21 => [116.336220, 39.995120],
    22 => [116.344930, 39.992730],
    23 => [116.338170, 39.987310],
    24 => [116.348540, 39.988920],
];

$pdo->beginTransaction();
try {
    $statement = $pdo->prepare(
        'UPDATE restaurant
         SET cover_img = :cover_img, longitude = :longitude, latitude = :latitude
         WHERE rid = :rid'
    );

    foreach ($coordinates as $rid => [$longitude, $latitude]) {
        $statement->execute([
            ':cover_img' => "uploads/restaurants/restaurant-{$rid}.jpg",
            ':longitude' => $longitude,
            ':latitude' => $latitude,
            ':rid' => $rid,
        ]);
    }
    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}

echo 'Updated ' . count($coordinates) . " restaurant records.\n";
