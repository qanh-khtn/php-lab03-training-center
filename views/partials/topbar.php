<?php
$isLoggedIn = !empty($_SESSION['is_logged_in']);
$userName = $_SESSION['user_name'] ?? 'Giáo viên';
?>
<header class="topbar">
    <a class="brand" href="/">Mini Training Center</a>
    <nav class="main-nav" aria-label="Primary navigation">
        <a href="/">Trang chủ</a>
        <a href="/courses">Khóa học</a>
        <a href="/about">Giới thiệu</a>
        <a href="/contact">Liên hệ</a>

        <?php if ($isLoggedIn): ?>
            <span class="user-pill" title="Người dùng đang đăng nhập">
                <span aria-hidden="true">&#9679;</span>
                <?= htmlspecialchars($userName) ?>
            </span>
            <a href="/logout">Đăng xuất</a>
        <?php else: ?>
            <a href="/login">Đăng nhập</a>
        <?php endif; ?>

        <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Chuyển giao diện tối">
            <span class="theme-track" aria-hidden="true">
                <span class="theme-icon">&#9790;</span>
            </span>
            <span class="theme-label">Dark</span>
        </button>
    </nav>
</header>
