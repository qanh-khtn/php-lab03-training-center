<?php
$title = $title ?? 'Khóa học';
$courses = $courses ?? [];
$created = $created ?? false;

function stockStatus(int $quantity): string {
    if ($quantity <= 0) return 'Hết chỗ';
    if ($quantity <= 5) return 'Sắp hết chỗ';
    return 'Đang mở';
}

function stockClass(int $quantity): string {
    if ($quantity <= 0) return 'danger';
    if ($quantity <= 5) return 'warning';
    return 'success';
}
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
        <?php if ($created): ?>
            <div class="alert success">Khóa học đã được tạo thành công. Luồng điều hướng (Redirect) hoạt động tốt!</div>
        <?php endif; ?>
        <div class="page-header">
            <div class="page-header-row">
                <div>
                    <h1>Danh sách khóa học</h1>
                    <p>Trang này được xử lý bởi CourseController@index.</p>
                </div>
                <a class="button" href="/courses/create">Mở khóa học mới</a>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã lớp</th>
                        <th>Tên khóa học</th>
                        <th>Giảng viên</th>
                        <th>Học phí</th>
                        <th>Số chỗ còn lại</th>
                        <th class="status-column">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?= htmlspecialchars($course['course_code'] ?? '') ?></td>
                        <td><strong><?= htmlspecialchars($course['name'] ?? '') ?></strong></td>
                        <td><?= htmlspecialchars($course['instructor'] ?? '') ?></td>
                        <td><?= number_format((float)($course['tuition'] ?? 0)) ?> VND</td>
                        <td><?= htmlspecialchars((string)($course['quantity'] ?? 0)) ?></td>
                        <td class="status-cell">
                            <span class="badge <?= stockClass((int)($course['quantity'] ?? 0)) ?>">
                                <?= stockStatus((int)($course['quantity'] ?? 0)) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php require dirname(__DIR__, 2) . '/views/partials/theme-script.php'; ?>
</body>
</html>
