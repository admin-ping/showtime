<?php
// 数据库配置
define('DB_HOST', 'localhost');
define('DB_NAME', 'showtime');
define('DB_USER', 'showtime');
define('DB_PASS', 'x6XJmmXXLJ4jtY6t');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}
?>