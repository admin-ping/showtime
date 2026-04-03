<?php
// test_db.php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=showtime;charset=utf8", "showtime", "x6XJmmXXLJ4jtY6t");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 测试查询
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "用户总数: " . $result['count'] . "\n";
    
    // 检查admin用户
    $stmt = $pdo->prepare("SELECT username, password FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    if ($admin) {
        echo "Admin用户存在，密码: " . $admin['password'] . "\n";
        echo "admin123的MD5: " . md5('admin123') . "\n";
    } else {
        echo "Admin用户不存在\n";
    }
    
} catch (Exception $e) {
    echo "数据库错误: " . $e->getMessage() . "\n";
}
?>