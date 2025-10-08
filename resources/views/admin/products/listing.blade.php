@extends('layouts.app')
@section('title', 'Danh sách sản phẩm')
@section('content')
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
                    <td><img src="{{IMAGE_UPLOAD_PATH}}{{$item->image}}" alt="" height="80"></td>
                    <td>{{$item->price}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->description}}</td>
                    <td>
                        <a href="#" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Sửa</a>
                        <a href="#" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Xóa</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection   