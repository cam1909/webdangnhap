<?php
session_start();
require 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (!empty($user) && !empty($pass)) {
        // Tìm user trong CSDL
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $userInfo = $stmt->fetch(PDO::FETCH_ASSOC);

        // Kiểm tra mật khẩu
        if ($userInfo && password_verify($pass, $userInfo['password'])) {
            // Lưu session khi đăng nhập thành công
            $_SESSION['user_id'] = $userInfo['id'];
            $_SESSION['username'] = $userInfo['username'];
            
            // Hiển thị thông báo bằng Javascript và chuyển hướng
            echo "<script>
                    alert('Đăng nhập thành công!');
                    window.location.href = 'welcome.php';
                  </script>";
            exit;
        } else {
            $message = "<div class='msg error'>Đăng nhập thất bại! Sai tài khoản hoặc mật khẩu.</div>";
        }
    } else {
        $message = "<div class='msg error'>Vui lòng nhập đủ thông tin!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập</h2>
        <?= $message ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Tên người dùng:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Đăng Nhập</button>
        </form>
        <a href="register.php" class="link-text">Chưa có tài khoản? Đăng ký ngay</a>
    </div>
</body>
</html>