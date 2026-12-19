<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/config.php';
$password = trim(stream_get_contents(STDIN));
if (strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, "请通过标准输入提供 12 至 72 字节的管理员密码。\n");
    exit(1);
}
$stmt = $pdo->prepare('INSERT INTO admin (admin_name, password) VALUES (?, ?)');
$stmt->execute(['admin', password_hash($password, PASSWORD_DEFAULT)]);
echo "已创建管理员。\n";
