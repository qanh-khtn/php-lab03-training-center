<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Support\Response;

class CourseController {
    public function index(): void {
        $courses = $this->getCourses();
        Response::view('courses/index', [
            'title' => 'Danh sách khóa học',
            'courses' => $courses,
            'created' => ($_GET['created'] ?? '') === '1'
        ]);
    }

    public function create(): void {
        Response::view('courses/create', [
            'title' => 'Mở khóa học mới',
            'error' => null
        ]);
    }

    public function store(): void {
        $name = trim($_POST['name'] ?? '');
        $instructor = trim($_POST['instructor'] ?? '');
        $tuition = (int)($_POST['tuition'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);

        if ($name === '' || $instructor === '' || $tuition <= 0 || $quantity < 0) {
            Response::view('courses/create', [
                'title' => 'Mở khóa học mới',
                'error' => 'Vui lòng nhập đầy đủ và chính xác thông tin khóa học.'
            ], 422);
        }
        Response::redirect('/courses?created=1');
    }

    public function apiIndex(): void
    {
        $courses = $this->getCourses();
        Response::json(200, $courses);
    }

    private function getCourses(): array {
        return require dirname(__DIR__) . '/Data/courses.php';
    }
}