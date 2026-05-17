<?php
$title = $title ?? 'Đăng nhập hệ thống';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <?php require dirname(__DIR__, 2) . '/views/partials/topbar.php'; ?>
    <main class="container">
        <h1><?= htmlspecialchars($title) ?></h1>
        <form class="form-card" method="POST" action="/login">
            <div class="form-group">
                <label>Tên đăng nhập (Demo)</label>
                <input type="text" name="username" placeholder="Nhập tên bất kỳ" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu (Demo)</label>
                <input type="password" name="password" placeholder="Nhập mật khẩu bất kỳ" required>
            </div>
            <button type="submit" class="button">Đăng nhập ngay</button>
        </form>
    </main>

    <?php require dirname(__DIR__, 2) . '/views/partials/theme-script.php'; ?>
</body>
</html>
