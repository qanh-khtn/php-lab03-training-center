<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class AboutController
{
    public function index(): void
    {
        Response::view('about', [
            'title' => 'Về chúng tôi',
            'content' => 'Mini Training Center là trung tâm đào tạo định hướng thực hành, tập trung vào Toán học ứng dụng, Khoa học Dữ liệu, Lập trình Web và Trí tuệ nhân tạo. Chúng tôi xây dựng các khóa học ngắn gọn, dễ tiếp cận nhưng bám sát nhu cầu thực tế, giúp học viên từng bước phát triển tư duy phân tích, kỹ năng lập trình và khả năng triển khai sản phẩm trong môi trường làm việc hiện đại.'
        ]);
    }
}
