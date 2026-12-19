<?php
$socket = getenv('DB_SOCKET');
$endpoint = $socket ? "unix_socket=$socket" : 'host=' . (getenv('DB_HOST') ?: '127.0.0.1')
    . ';port=' . (getenv('DB_PORT') ?: '3306');
$dbname = getenv('DB_NAME') ?: 'solo_dining';
try {
    $pdo = new PDO("mysql:$endpoint;dbname=$dbname;charset=utf8mb4",
        getenv('DB_USER') ?: 'solo_app', getenv('DB_PASSWORD') ?: '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
} catch (PDOException $e) {
    http_response_code(503);
    fwrite(PHP_SAPI === 'cli' ? STDERR : fopen('php://output', 'w'), '无法连接数据库，请检查数据库环境变量。');
    exit(1);
}
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}
