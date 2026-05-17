<?php
$title = $title ?? 'Về chúng tôi';
$content = $content ?? 'Trung tâm đào tạo chuyên sâu.';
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
        <div class="card about-card">
            <p><?= htmlspecialchars($content) ?></p>
        </div>
    </main>

    <?php require dirname(__DIR__) . '/views/partials/theme-script.php'; ?>
</body>
</html>
