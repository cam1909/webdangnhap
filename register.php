<?php
require 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (!empty($user) && !empty($pass)) {
        // Kiểm tra xem username đã tồn tại chưa
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$user]);
        
        if ($stmt->rowCount() > 0) {
            $message = "<div class='msg error'>Tên người dùng đã tồn tại!</div>";
        } else {
            // Băm mật khẩu (Hashing)
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            
            // Lưu vào CSDL
            $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
            $insertStmt = $pdo->prepare($sql);
            
            if ($insertStmt->execute([$user, $hashed_password])) {
                $message = "<div class='msg success'>Đăng ký thành công!</div>";
            } else {
                $message = "<div class='msg error'>Có lỗi xảy ra, vui lòng thử lại!</div>";
            }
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
    <title>Đăng Ký Tài Khoản</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Ký Tài Khoản</h2>
        <?= $message ?>
        <form method="POST" action="register.php">
            <div class="form-group">
                <label>Tên người dùng:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Đăng Ký</button>
        </form>
        <a href="login.php" class="link-text">Đã có tài khoản? Đăng nhập tại đây</a>
    </div>
</body>
</html>