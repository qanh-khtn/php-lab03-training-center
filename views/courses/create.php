<?php
$title = $title ?? 'Mở khóa học mới';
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
    <header class="topbar">
        <strong>Mini Training Center</strong>
        <nav><a href="/courses">Quay lại</a></nav>
    </header>
    <main class="container">
        <h1>Mở khóa học mới</h1>
        <p>Form này sẽ gửi yêu cầu đến <code>POST /courses</code>.</p>
        <?php if ($error): ?>
            <div class="alert danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form class="form-card" method="POST" action="/courses">
            <div class="form-group">
                <label>Tên khóa học</label>
                <input type="text" name="name" placeholder="Ví dụ: Machine Learning Foundation" required>
            </div>
            <div class="form-group">
                <label>Giảng viên phụ trách</label>
                <input type="text" name="instructor" placeholder="Nhập tên giảng viên">
            </div>
            <div class="form-group">
                <label>Học phí (VND)</label>
                <input type="number" name="tuition" placeholder="2000000">
            </div>
            <div class="form-group">
                <label>Số lượng học viên tối đa</label>
                <input type="number" name="quantity" placeholder="20">
            </div>
            <button class="button" type="submit">Lưu khóa học</button>
            <a class="button secondary" href="/courses">Hủy bỏ</a>
        </form>
    </main>
</body>
</html>