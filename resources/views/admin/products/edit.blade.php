@extends('layouts.app')
@section('title', 'Sửa mới sản phẩm')
@section('content')
<h1>Sửa sản phẩm</h1>
<form method="POST" action="{{APP_URL}}admin/products/update/{{$productCurrent->id}}" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm</label>
        <input type="text" class="form-control" name="name" required value="{{$productCurrent->name}}">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Ảnh sản phẩm</label>
        <input type="file" class="form-control" name="image"  >
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Giá</label>
        <input type="number" class="form-control" name="price"  value="{{$productCurrent->price}}">
    </div>
    <div class="mb-3">
        <label for="quantity" class="form-label">Số lượng</label>
        <input type="number" class="form-control"  name="quantity"  value="{{$productCurrent->quantity}}">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea class="form-control"  name="description" rows="3" >{{$productCurrent->quantity}}</textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Sửa sản phẩm</button>
</form>

@endsection
