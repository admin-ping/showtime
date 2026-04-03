<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// 使用绝对路径包含文件
$rootDir = dirname(__DIR__);
require_once $rootDir . '/includes/auth.php';
require_once $rootDir . '/includes/functions.php';




// 验证登录状态
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => '未授权访问']);
    exit();
}

// 获取请求数据
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            $current = getCountdownState();
            $newSeconds = $current['seconds'] + ($input['value'] ?? 60);
            updateCountdownState(['seconds' => $newSeconds]);
            break;
            
        case 'subtract':
            $current = getCountdownState();
            $newSeconds = max(0, $current['seconds'] - ($input['value'] ?? 60));
            updateCountdownState(['seconds' => $newSeconds]);
            break;
            
        case 'set':
            $newSeconds = max(0, $input['value'] ?? 0);
            updateCountdownState(['seconds' => $newSeconds]);
            break;
            
        case 'toggle':
            $current = getCountdownState();
            $newActive = !$current['is_active'];
            updateCountdownState(['is_active' => $newActive]);
            break;
            
        case 'reset':
            updateCountdownState([
                'seconds' => 3600,
                'is_active' => false
            ]);
            break;
            
        case 'updateSettings':
            $updates = [];
            if (isset($input['showDate'])) $updates['show_date'] = (bool)$input['showDate'];
            if (isset($input['showWeather'])) $updates['show_weather'] = (bool)$input['showWeather'];
            if (isset($input['showLocation'])) $updates['show_location'] = (bool)$input['showLocation'];
            if (isset($input['dateFormat'])) $updates['date_format'] = $input['dateFormat'];
            
            if (!empty($updates)) {
                updateCountdownState($updates);
            }
            break;
            
        default:
            throw new Exception('无效的操作');
    }
    
    $updatedState = getCountdownState();
    echo json_encode(['success' => true, 'state' => $updatedState]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>