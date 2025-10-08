<?php
namespace App\Controllers;
class HomeController {
    public function index() {
        view('clients.home');
    }
    public function detail(){
        echo "Đây là trang chi tiết";
    }
}