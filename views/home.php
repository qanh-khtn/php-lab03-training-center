<?php
$title = $title ?? 'Home';
$message = $message ?? '';
$loginSuccess = ($_GET['login'] ?? '') === 'success';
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
            <a href="/login">Đăng nhập</a>
        </nav>
    </header>
    <main class="container">
        <?php if ($loginSuccess): ?>
            <div class="alert success">Đăng nhập yêu cầu xử lý thành công! Bạn đã được điều hướng về trang chủ.</div>
        <?php endif; ?>
        <section class="hero">
            <h1><?= htmlspecialchars($title) ?></h1>
            <p><?= htmlspecialchars($message) ?></p>
        </section>
        <section class="grid">
            <div class="card">
                <h3>HTML Response</h3>
                <p>Truy cập <code>/</code> hoặc <code>/courses</code>.</p>
            </div>
            <div class="card">
                <h3>JSON Response</h3>
                <p>Truy cập <code>/health</code> để kiểm tra hệ thống.</p>
            </div>
            <div class="card">
                <h3>Redirect Response</h3>
                <p>Truy cập <code>/go-home</code> hoặc submit form login.</p>
            </div>
            <div class="card">
                <h3>404/405 Error</h3>
                <p>Thử truy cập <code>/unknown</code> hoặc <code>POST /health</code>.</p>
            </div>
        </section>
    </main>
</body>
</html>