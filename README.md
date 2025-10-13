M: model -> đặt tên class phải là PascalCase. Ví dụ: class HinhChuNhat
C: controller -> cũng đặt theo kiểu PascalCase
V: view -> resource/views
		->views
index.php: Tất cả route đều chạy qua file này
routes/route.php: Viết các route ở đây
env.php: file chứa các biến const như cấu hình DB, APP_URL,....

Thứ tự làm code:
Bước 1: Tạo url trong route. Ví dụ: http://localhost/fall2025/ca4_246/BasePHPThayTrung/admin/products
Bước 2: Tạo controller. Ví dụ ProductController trong thư mục controller/admin/ với namespace(tên đường dẫn thư m
 là namespace App\Controllers\Admin;
Bước 3: Viết model
Bước 4: Viết view
Bước 5: Vào Controller để gọi model và đổ dữ liệu ra view