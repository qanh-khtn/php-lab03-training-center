# PHP Lab03 - Mini Training Center Routing App

Đây là project thực hành Lab03 về Front Controller, Router, Controller và chuẩn hóa Response trong PHP. Ứng dụng được xây dựng theo chủ đề Mini Training Center Routing App, mô phỏng một hệ thống quản lý khóa học đơn giản cho trung tâm đào tạo.

## Mục tiêu

Project tập trung vào các nội dung chính sau:

- Tổ chức project PHP có cấu trúc rõ ràng.
- Sử dụng `public/index.php` làm Front Controller.
- Xây dựng Router để ánh xạ HTTP method và URL đến controller/action.
- Tách controller theo từng nhóm chức năng.
- Chuẩn hóa response HTML, JSON, redirect, 404 và 405.
- Tạo dữ liệu mẫu bằng array PHP.
- Xây dựng giao diện HTML/CSS cơ bản cho các trang trong hệ thống.
- Bổ sung session authentication demo, dark mode, trang About, Contact và API danh sách khóa học.

## Yêu cầu môi trường

Cần cài đặt trước:

- PHP
- Composer
- Git

Kiểm tra môi trường bằng các lệnh:

```bash
php -v
composer --version
git --version
```

## Cài đặt

Tại thư mục gốc của project, chạy:

```bash
composer dump-autoload
```

Lệnh này tạo lại autoload theo cấu hình PSR-4 trong `composer.json`.

## Chạy ứng dụng

Chạy server PHP bằng lệnh:

```bash
php -S localhost:8000 -t public public/index.php
```

Sau đó mở trình duyệt tại:

```text
http://localhost:8000
```

## Cấu trúc thư mục

```text
php-lab03/
├── composer.json
├── public/
│   ├── index.php
│   └── assets/
│       └── style.css
├── src/
│   ├── Controllers/
│   ├── Core/
│   ├── Data/
│   └── Support/
├── vendor/
└── views/
    ├── auth/
    ├── courses/
    └── partials/
```

Trong đó:

- `public/index.php`: Front Controller, tiếp nhận request và gọi Router.
- `src/Core/Router.php`: Router xử lý ánh xạ method + path đến controller/action.
- `src/Support/Response.php`: Helper chuẩn hóa response.
- `src/Controllers`: Chứa các controller theo nhóm chức năng.
- `src/Data/courses.php`: Dữ liệu mẫu danh sách khóa học.
- `views`: Chứa các file giao diện HTML/PHP.
- `public/assets/style.css`: File CSS tập trung cho toàn bộ giao diện.

## Danh sách route chính

| Method | URL | Controller@Action | Mô tả |
| --- | --- | --- | --- |
| GET | `/` | `HomeController@index` | Trang chủ |
| GET | `/health` | `HealthController@index` | Health check trả JSON |
| GET | `/courses` | `CourseController@index` | Danh sách khóa học |
| GET | `/courses/create` | `CourseController@create` | Form tạo khóa học |
| POST | `/courses` | `CourseController@store` | Xử lý submit form khóa học |
| GET | `/login` | `AuthController@loginView` | Form đăng nhập demo |
| POST | `/login` | `AuthController@login` | Xử lý đăng nhập demo bằng session |
| GET | `/logout` | `AuthController@logout` | Đăng xuất và hủy session |
| GET | `/go-home` | `HomeController@goHome` | Redirect về trang chủ |
| GET | `/about` | `AboutController@index` | Trang giới thiệu |
| GET | `/contact` | `ContactController@index` | Trang liên hệ |
| GET | `/api/courses` | `CourseController@apiIndex` | API trả danh sách khóa học dạng JSON |

## Chuẩn response đã xử lý

Ứng dụng xử lý các loại response sau:

- `200 OK` khi trả trang HTML thành công.
- `200 OK` khi trả JSON cho route `/health` và `/api/courses`.
- `302 Found` khi redirect qua `/go-home`, `/login`, `/logout` hoặc sau khi submit form khóa học thành công.
- `404 Not Found` khi truy cập URL không tồn tại.
- `405 Method Not Allowed` khi URL có tồn tại nhưng gọi sai HTTP method.

Header quan trọng:

- HTML response có `Content-Type: text/html; charset=UTF-8`.
- JSON response có `Content-Type: application/json; charset=UTF-8`.
- Redirect response có header `Location`.
- Response 405 có header `Allow` nếu xác định được method hợp lệ.

## Chức năng đã xây dựng

Project hiện có các chức năng chính:

- Trang chủ giới thiệu hệ thống Mini Training Center.
- Trang danh sách khóa học với dữ liệu mẫu.
- Form tạo khóa học demo.
- Health check trả JSON.
- API danh sách khóa học trả JSON.
- Đăng nhập và đăng xuất demo bằng `$_SESSION`.
- Navbar động theo trạng thái đăng nhập.
- Dark mode lưu trạng thái bằng `localStorage`.
- Trang giới thiệu và trang liên hệ.
- Xử lý 404 và 405 thông qua Router.

## Kiểm tra nhanh bằng curl

Kiểm tra trang chủ:

```bash
curl -i http://localhost:8000/
```

Kiểm tra JSON health check:

```bash
curl -i http://localhost:8000/health
```

Kiểm tra API danh sách khóa học:

```bash
curl -i http://localhost:8000/api/courses
```

Kiểm tra redirect:

```bash
curl -i http://localhost:8000/go-home
```

Kiểm tra 404:

```bash
curl -i http://localhost:8000/unknown
```

Kiểm tra 405:

```bash
curl -i -X POST http://localhost:8000/health
```

Kiểm tra đăng nhập demo:

```bash
curl -i -X POST http://localhost:8000/login -d "username=demo&password=demo"
```

## Ghi chú

Form tạo khóa học hiện đang mô phỏng xử lý submit và redirect sau khi gửi thành công. Dữ liệu khóa học mẫu vẫn được lưu trong file array PHP tại `src/Data/courses.php`. Nếu phát triển tiếp, có thể mở rộng sang lưu dữ liệu bằng database, thêm CRUD đầy đủ, validation chi tiết hơn và middleware kiểm tra đăng nhập.
