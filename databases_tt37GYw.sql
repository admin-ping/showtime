-- 创建数据库
CREATE DATABASE IF NOT EXISTS countdown_system;
USE countdown_system;

-- 如果需要重新创建用户表，使用MD5加密
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(32) NOT NULL,  -- MD5是32位字符串
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- 倒计时状态表
CREATE TABLE countdown_state (
    id INT PRIMARY KEY DEFAULT 1,
    seconds INT DEFAULT 3600,
    is_active BOOLEAN DEFAULT FALSE,
    show_date BOOLEAN DEFAULT TRUE,
    show_weather BOOLEAN DEFAULT FALSE,
    show_location BOOLEAN DEFAULT FALSE,
    date_format VARCHAR(50) DEFAULT 'Y-m-d H:i:s',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 插入默认状态
INSERT INTO countdown_state (id) VALUES (1) ON DUPLICATE KEY UPDATE id=1;

-- 插入默认管理员用户（密码: admin123，MD5: 21232f297a57a5a743894a0e4a801fc3）
INSERT INTO users (username, password) VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3');