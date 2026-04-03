<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../includes/functions.php';

try {
    $state = getCountdownState(); // 从数据库获取当前状态
    echo json_encode(['success' => true, 'state' => $state]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>