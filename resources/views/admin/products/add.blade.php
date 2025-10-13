@extends('layouts.app')
@section('title', 'Thêm mới sản phẩm')
@section('content')
<h1>Thêm sản phẩm</h1>
<form method="POST" action="{{APP_URL}}admin/products/store" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm</label>
        <input type="text" class="form-control" name="name" required>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Ảnh sản phẩm</label>
        <input type="file" class="form-control" name="image" >
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Giá</label>
        <input type="number" class="form-control" name="price" >
    </div>
    <div class="mb-3">
        <label for="quantity" class="form-label">Số lượng</label>
        <input type="number" class="form-control"  name="quantity" >
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea class="form-control"  name="description" rows="3" ></textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Thêm sản phẩm</button>
</form>

@endsection
