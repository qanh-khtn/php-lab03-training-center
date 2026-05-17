<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Support\Response;

class HomeController {
    public function index(): void {
        Response::view('home', [
            'title' => 'Mini Training Center',
            'message' => 'Hệ thống quản lý đào tạo - Week 3 Lab'
        ]);
    }

    public function goHome(): void {
        Response::redirect('/');
    }
}