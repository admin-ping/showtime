<?php
// 使用绝对路径 - 获取项目根目录
$rootDir = dirname(__DIR__); // __DIR__ 是当前文件目录，dirname() 获取上一级目录
require_once $rootDir . '/config/database.php';

function getCountdownState() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM countdown_state WHERE id = 1");
    $stmt->execute();
    return $stmt->fetch();
}

function updateCountdownState($data) {
    global $pdo;
    
    $fields = [];
    $values = [];
    
    foreach ($data as $key => $value) {
        $fields[] = "$key = ?";
        $values[] = $value;
    }
    
    $values[] = 1; // WHERE id = 1
    
    $sql = "UPDATE countdown_state SET " . implode(', ', $fields) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}

function formatTime($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    
    return [
        'hours' => str_pad($hours, 2, '0', STR_PAD_LEFT),
        'minutes' => str_pad($minutes, 2, '0', STR_PAD_LEFT),
        'seconds' => str_pad($secs, 2, '0', STR_PAD_LEFT)
    ];
}

function getCurrentDateTime($format = 'Y-m-d H:i:s') {
    return date($format);
}
?>