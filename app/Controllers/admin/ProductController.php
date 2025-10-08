<?php
namespace App\Controllers\Admin;
class ProductController {
    public function index() {
        $productModel = new \App\Models\ProductModel();
        $products = $productModel->all();
        // dd($products);
        // Truyền dữ liệu sản phẩm vào view
        view('admin.products.listing', ['products' => $products]);
    }
    public function create() {
        echo "Đây là trang thêm mới sản phẩm";
    }
    public function store() {
        echo "Xử lý lưu sản phẩm mới";
    }
    public function edit() {
        echo "Đây là trang chỉnh sửa sản phẩm";
    }
    public function update() {
        echo "Xử lý cập nhật sản phẩm";
    }
    public function delete() {
        echo "Xử lý xóa sản phẩm";
    }
}