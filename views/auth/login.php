<?php
$title = $title ?? 'Đăng nhập';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="topbar">
        <strong>Mini Training Center</strong>
        <nav>
            <a href="/">Trang chủ</a>
            <a href="/courses">Khóa học</a>
        </nav>
    </header>
    <main class="container">
        <h1>Đăng nhập Portal Quản lý</h1>
        <p>Trang minh họa việc tách nhóm chức năng xác thực và xử lý phản hồi điều hướng.</p>
        <form class="form-card" method="POST" action="/login">
            <div class="form-group">
                <label>Email tài khoản</label>
                <input type="email" name="email" placeholder="giao-vu@titancenter.edu.vn">
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="******">
            </div>
            <button type="submit">Đăng nhập</button>
        </form>
    </main>
</body>
</html>