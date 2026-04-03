<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$state = getCountdownState();
$time = formatTime($state['seconds']);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>倒计时控制系统</title>
    <link rel="stylesheet" href="public/css/admin-style.css">
</head>
<body>
    <div class="container">
        <!-- 顶部导航 -->
        <nav class="navbar">
            <div class="nav-left">
                <h1>倒计时控制系统</h1>
            </div>
            <div class="nav-right">
                <a href="display.php" target="_blank" class="view-btn">查看展示页面</a>
                <span>欢迎, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="logout-btn">退出</a>
            </div>
        </nav>

        <!-- 控制面板 -->
        <div class="admin-panel">
            <h2>控制面板</h2>
            
            <!-- 时间控制 -->
            <div class="control-section">
                <h3>时间控制</h3>
                <div class="time-controls">
                    <button onclick="addTime(60)" class="btn btn-success">+1分钟</button>
                    <button onclick="addTime(300)" class="btn btn-success">+5分钟</button>
                    <button onclick="addTime(900)" class="btn btn-success">+15分钟</button>
                    <button onclick="subtractTime(60)" class="btn btn-warning">-1分钟</button>
                    <button onclick="subtractTime(300)" class="btn btn-warning">-5分钟</button>
                    <button onclick="subtractTime(900)" class="btn btn-warning">-15分钟</button>
                </div>
                
                <div class="custom-time">
                    <input type="number" id="customSeconds" placeholder="自定义秒数" min="0">
                    <button onclick="setCustomTime()" class="btn btn-primary">设置时间</button>
                </div>
            </div>

            <!-- 操作按钮 -->
            <div class="action-buttons">
                <button onclick="toggleCountdown()" id="startStopBtn" class="btn btn-large <?php echo $state['is_active'] ? 'btn-danger' : 'btn-success'; ?>">
                    <?php echo $state['is_active'] ? '暂停' : '开始'; ?>
                </button>
                <button onclick="resetCountdown()" class="btn btn-large btn-secondary">重置</button>
            </div>

            <!-- 显示设置 -->
            <div class="settings-section">
                <h3>显示设置</h3>
                <div class="settings-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" id="showDate" <?php echo $state['show_date'] ? 'checked' : ''; ?> onchange="updateSettings()">
                        显示日期
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="showWeather" <?php echo $state['show_weather'] ? 'checked' : ''; ?> onchange="updateSettings()">
                        显示天气
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="showLocation" <?php echo $state['show_location'] ? 'checked' : ''; ?> onchange="updateSettings()">
                        显示位置
                    </label>
                </div>
                
                <div class="date-format">
                    <label>日期格式:</label>
                    <select id="dateFormat" onchange="updateSettings()">
                        <option value="Y-m-d H:i:s" <?php echo $state['date_format'] === 'Y-m-d H:i:s' ? 'selected' : ''; ?>>YYYY-MM-DD HH:mm:ss</option>
                        <option value="m/d/Y H:i" <?php echo $state['date_format'] === 'm/d/Y H:i' ? 'selected' : ''; ?>>MM/DD/YYYY HH:mm</option>
                        <option value="d/m/Y H:i" <?php echo $state['date_format'] === 'd/m/Y H:i' ? 'selected' : ''; ?>>DD/MM/YYYY HH:mm</option>
                        <option value="Y年m月d日 H:i" <?php echo $state['date_format'] === 'Y年m月d日 H:i' ? 'selected' : ''; ?>>中文格式</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 全局变量
        let currentState = {
            seconds: <?php echo $state['seconds']; ?>,
            isActive: <?php echo $state['is_active'] ? 'true' : 'false'; ?>,
            showDate: <?php echo $state['show_date'] ? 'true' : 'false'; ?>,
            showWeather: <?php echo $state['show_weather'] ? 'true' : 'false'; ?>,
            showLocation: <?php echo $state['show_location'] ? 'true' : 'false'; ?>,
            dateFormat: '<?php echo addslashes($state['date_format']); ?>'
        };

        // API调用函数
        async function makeApiCall(action, data = {}) {
            const response = await fetch('api/countdown.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ action, ...data })
            });
            
            const result = await response.json();
            
            if (result.success) {
                updateUI(result.state);
                return result.state;
            } else {
                alert('操作失败: ' + result.error);
            }
        }

        // 更新UI
        function updateUI(state) {
            currentState = state;
            
            // 更新时间显示
            const hours = Math.floor(state.seconds / 3600);
            const minutes = Math.floor((state.seconds % 3600) / 60);
            const seconds = state.seconds % 60;
            
            // 这里只更新控制面板的时间显示（如果有的话）
            // 实际展示页面会通过自己的轮询或刷新来获取最新状态
        }

        // 控制函数
        function addTime(seconds) {
            makeApiCall('add', { value: seconds });
        }

        function subtractTime(seconds) {
            makeApiCall('subtract', { value: seconds });
        }

        function setCustomTime() {
            const customSeconds = document.getElementById('customSeconds').value;
            if (customSeconds && parseInt(customSeconds) >= 0) {
                makeApiCall('set', { value: parseInt(customSeconds) });
            }
        }

        function toggleCountdown() {
            makeApiCall('toggle');
        }

        function resetCountdown() {
            makeApiCall('reset');
        }

        function updateSettings() {
            const settings = {
                showDate: document.getElementById('showDate').checked,
                showWeather: document.getElementById('showWeather').checked,
                showLocation: document.getElementById('showLocation').checked,
                dateFormat: document.getElementById('dateFormat').value
            };
            makeApiCall('updateSettings', settings);
        }
    </script>
</body>
</html>