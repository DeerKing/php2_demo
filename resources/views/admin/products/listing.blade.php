@extends('layouts.app')
@section('title', 'Danh sách sản phẩm')
@section('content')
    <a href="{{APP_URL}}/admin/products/add" class="btn btn-success mb-3"><i class="fa fa-plus"></i> Thêm mới</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Ảnh</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
                <tr>
                    <td>{{$item->id}}</td>
                    <td>{{$item->name}}</td>
                    <td><img src="{{APP_URL}}{{$item->image}}" alt="" height="80"></td>
                    <td>{{$item->price}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->description}}</td>
                    <td>
                        <a href="{{APP_URL}}admin/products/edit/{{$item->id}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Sửa</a>
                        <a href="{{APP_URL}}admin/products/delete/{{$item->id}}" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có muốn xóa hay không?')"><i class="fa fa-trash"></i> Xóa</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection   