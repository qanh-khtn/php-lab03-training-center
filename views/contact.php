<?php
$title = $title ?? 'Liên hệ giáo vụ';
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
        <h1><?= htmlspecialchars($title) ?></h1>
        <form class="form-card" onsubmit="event.preventDefault(); alert('Đã gửi liên hệ thành công!');">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" placeholder="Nhập tên của bạn" required>
            </div>
            <div class="form-group">
                <label>Nội dung liên hệ</label>
                <textarea rows="4" placeholder="Nhập nội dung cần hỗ trợ..." required></textarea>
            </div>
            <button type="submit" class="button">Gửi liên hệ</button>
        </form>
    </main>

    <?php require dirname(__DIR__) . '/views/partials/theme-script.php'; ?>
</body>
</html>
