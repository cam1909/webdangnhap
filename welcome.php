<?php
session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Chủ</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-container { max-width: 600px; text-align: center; }
        .btn-logout { background-color: #dc3545; margin-top: 20px; width: auto; padding: 10px 20px;}
        .btn-logout:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <div class="container welcome-container">
        <h2>Chào mừng, Quynh Anh </h2>
        <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
        
        <form method="GET" action="welcome.php">
            <button type="submit" name="logout" class="btn btn-logout">Đăng Xuất</button>
        </form>
    </div>
</body>
</html>