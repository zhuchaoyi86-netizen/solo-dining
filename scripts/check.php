<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/config.php';

foreach (['restaurant', 'recipe', 'review', 'user', 'admin', 'shop_apply'] as $table) {
    $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    echo "$table  $count\n";
    if (in_array($table, ['restaurant', 'recipe'], true) && !$count) {
        throw new RuntimeException("No demo rows in $table");
    }
}
$missing = $pdo->query('SELECT COUNT(*) FROM recipe p LEFT JOIN restaurant r ON p.rid=r.rid
                        WHERE r.rid IS NULL')->fetchColumn();
if ($missing) {
    throw new RuntimeException('Found recipes without a restaurant');
}
echo "OK\n";
