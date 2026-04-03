<?php
require_once 'includes/functions.php';

$state = getCountdownState();
$time = formatTime($state['seconds']);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>倒计时展示</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .display-area {
            text-align: center;
            color: white;
            padding: 20px;
        }

        .countdown-display {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 25px;
            margin: 40px 0;
        }

        .time-unit {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 40px 25px;
            border-radius: 20px;
            min-width: 140px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .time-unit span:first-child {
            font-size: 3.5em;
            font-weight: bold;
            display: block;
            margin-bottom: 15px;
            font-family: 'Courier New', monospace;
        }

        .label {
            font-size: 1.4em;
            opacity: 0.9;
            font-weight: 600;
        }

        .optional-info {
            margin-top: 30px;
        }

        .info-item {
            margin: 12px 0;
            font-size: 1.2em;
            opacity: 0.95;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 10px;
            display: inline-block;
        }

        .completion-message {
            font-size: 2.5em;
            font-weight: bold;
            color: #FFD700;
            margin-top: 20px;
            animation: pulse 2s infinite;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* 响应式设计 */
        @media (max-width: 768px) {
            .time-unit {
                min-width: 100px;
                padding: 30px 20px;
            }
            
            .time-unit span:first-child {
                font-size: 2.5em;
            }
            
            .label {
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>
    <div class="display-area">
        <div id="countdownDisplay" class="countdown-display">
            <div class="time-unit">
                <span id="hours"><?php echo $time['hours']; ?></span>
                <span class="label">时</span>
            </div>
            <div class="time-unit">
                <span id="minutes"><?php echo $time['minutes']; ?></span>
                <span class="label">分</span>
            </div>
            <div class="time-unit">
                <span id="seconds"><?php echo $time['seconds']; ?></span>
                <span class="label">秒</span>
            </div>
        </div>
        
        <div id="optionalInfo" class="optional-info">
            <?php if ($state['show_date']): ?>
                <div id="dateDisplay" class="info-item">
                    当前时间: <?php echo getCurrentDateTime($state['date_format']); ?>
                </div>
            <?php endif; ?>
            <?php if ($state['show_weather']): ?>
                <div id="weatherDisplay" class="info-item">天气信息加载中...</div>
            <?php endif; ?>
            <?php if ($state['show_location']): ?>
                <div id="locationDisplay" class="info-item">位置信息加载中...</div>
            <?php endif; ?>
        </div>
        
        <div id="completionMessage" class="completion-message" style="display: none;">
            ⏰ 倒计时完成！
        </div>
    </div>

    <script>
let currentState = {
    seconds: 3600,
    is_active: false,
    show_date: true,
    show_weather: false,
    show_location: false,
    date_format: 'Y-m-d H:i:s'
};

let countdownInterval = null;

// 初始化页面
async function initDisplay() {
    try {
        // 首次加载时获取最新状态
        const response = await fetch('api/public.php?' + Date.now()); // 添加时间戳防止缓存
        const result = await response.json();
        
        if (result.success) {
            currentState = result.state;
            updateDisplayFromState();
            
            // 开始倒计时（如果激活）
            if (currentState.is_active) {
                startCountdown();
            }
        }
    } catch (error) {
        console.error('初始化失败:', error);
    }
    
    // 每10秒同步一次服务器状态
    setInterval(syncWithServer, 10000);
}

// 同步服务器状态
async function syncWithServer() {
    try {
        const response = await fetch('api/public.php?' + Date.now());
        const result = await response.json();
        
        if (result.success) {
            const serverState = result.state;
            
            // 检查状态是否发生变化
            if (serverState.is_active !== currentState.is_active || 
                Math.abs(serverState.seconds - currentState.seconds) > 2) {
                
                currentState = serverState;
                updateDisplayFromState();
                
                // 根据服务器状态调整本地倒计时
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;
                }
                
                if (currentState.is_active) {
                    startCountdown();
                }
            }
        }
    } catch (error) {
        console.log('同步服务器状态失败:', error);
    }
}

// 开始倒计时
function startCountdown() {
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }
    
    countdownInterval = setInterval(() => {
        if (currentState.is_active && currentState.seconds > 0) {
            currentState.seconds--;
            updateDisplayFromState();
        } else if (currentState.seconds <= 0) {
            // 倒计时结束
            currentState.is_active = false;
            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
            updateDisplayFromState();
        }
    }, 1000);
}

// 更新显示
function updateDisplayFromState() {
    const timeParts = formatTime(currentState.seconds);
    document.getElementById('hours').textContent = timeParts.hours;
    document.getElementById('minutes').textContent = timeParts.minutes;
    document.getElementById('seconds').textContent = timeParts.seconds;
    
    // 更新按钮状态
    const startBtn = document.getElementById('startBtn');
    const pauseBtn = document.getElementById('pauseBtn');
    if (startBtn && pauseBtn) {
        if (currentState.is_active) {
            startBtn.style.display = 'none';
            pauseBtn.style.display = 'inline-block';
        } else {
            startBtn.style.display = 'inline-block';
            pauseBtn.style.display = 'none';
        }
    }
    
    // 更新日期显示
    if (currentState.show_date) {
        document.getElementById('current-date').style.display = 'block';
        updateDateDisplay();
    } else {
        document.getElementById('current-date').style.display = 'none';
    }
}

// 格式化时间
function formatTime(totalSeconds) {
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    
    return {
        hours: String(hours).padStart(2, '0'),
        minutes: String(minutes).padStart(2, '0'),
        seconds: String(seconds).padStart(2, '0')
    };
}

// 页面加载完成后初始化
document.addEventListener('DOMContentLoaded', initDisplay);
</script>