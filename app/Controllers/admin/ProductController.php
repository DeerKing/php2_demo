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
    public function add() {
        
        view('admin.products.add');
    }
    public function store() {
        //Xử lý thêm sản phẩm
        //Kiểm tra xem người dùng click nút submit chưa
        if(isset($_POST['submit'])){
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $description = $_POST['description'] ?? '';
            $quantity = $_POST['quantity'] ?? 0;
            $file = $_FILES['image'] ?? null;
            // dd($file);
            //Xử lý validate dữ liệu
            if($file['name'] != ''){
                $image = upload_file($file, 'images');
            }
            $data = [
                'name' => $name,
                'price' => $price,
                'description' => $description,
                'quantity' => $quantity,
                'image' => $image ?? '',
            ];
            //Lưu dữ liệu vào database
            $productModel = new \App\Models\ProductModel();
            $productModel->create($data);
            //Chuyển hướng về trang danh sách sản phẩm
            redirect('/admin/products');
        }
    }
    public function edit($id) {
        $productModel = new \App\Models\ProductModel();      
        $productCurrent = $productModel->find($id);
        // dd($productCurrent);
        view('admin.products.edit', ['productCurrent' => $productCurrent]);
    }
    public function update($id) {
        // echo $id;
        // dd($_POST);
        $productModel = new \App\Models\ProductModel();      
        $productCurrent = $productModel->find($id);
        //Kiểm tra xem người dùng click nút submit chưa
        if(isset($_POST['submit'])){
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $description = $_POST['description'] ?? '';
            $quantity = $_POST['quantity'] ?? 0;
            $file = $_FILES['image'] ?? null;
            // dd($file);
            //Xử lý validate dữ liệu
            if($file['name'] != ''){
                $image = upload_file($file, 'images');
            }
            $data = [
                'name' => $name,
                'price' => $price,
                'description' => $description,
                'quantity' => $quantity,
                'image' => $image ?? $productCurrent->image,
            ];
            //Lưu dữ liệu vào database
            $productModel = new \App\Models\ProductModel();
            $productModel->update($id, $data);
            //Chuyển hướng về trang danh sách sản phẩm
            redirect('/admin/products');
        }
    }
    public function delete($id) {
        if($id > 0){
            $productModel = new \App\Models\ProductModel();
            $productModel->delete($id);
            redirect('/admin/products');
        }
    }
}