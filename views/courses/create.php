<?php
$title = $title ?? 'Tạo khóa học mới';
$error = $error ?? null;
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
        <?php if ($error): ?>
            <div class="alert danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form class="form-card" action="/courses" method="POST">
            <div class="form-group">
                <label>Tên khóa học</label>
                <input type="text" name="name" required placeholder="Nhập tên khóa học">
            </div>
            <div class="form-group">
                <label>Giảng viên</label>
                <input type="text" name="instructor" required placeholder="Tên giảng viên">
            </div>
            <div class="form-group">
                <label>Học phí (VND)</label>
                <input type="number" name="tuition" required placeholder="Ví dụ: 2000000">
            </div>
            <div class="form-group">
                <label>Số lượng học viên tối đa</label>
                <input type="number" name="quantity" required placeholder="Ví dụ: 20">
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Lưu khóa học</button>
                <a class="button secondary" href="/courses">Hủy bỏ</a>
            </div>
        </form>
    </main>

    <?php require dirname(__DIR__, 2) . '/views/partials/theme-script.php'; ?>
</body>
</html>
