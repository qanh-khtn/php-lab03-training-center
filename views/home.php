<?php
$title = $title ?? 'Trang chủ';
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
    <?php require dirname(__DIR__) . '/views/partials/topbar.php'; ?>
    <main class="container">
        <?php if ($loginSuccess): ?>
            <div class="alert success">Đăng nhập thành công! Chào mừng trở lại.</div>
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
                <p>Truy cập <code>/health</code> hoặc API <code>/api/courses</code>.</p>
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

    <?php require dirname(__DIR__) . '/views/partials/theme-script.php'; ?>
</body>
</html>
