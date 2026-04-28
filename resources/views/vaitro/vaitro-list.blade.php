@extends('layout.admin')
@section('body')

<a href="{{route('vaitro.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-primary text-center mb-3">Quản Lý Vai Trò</h1>
</a>
<div class="d-flex justify-content-between mb-3">
    <a href="{{route('vaitro.create')}}" class="btn btn-primary">Thêm vai trò mới</a>
</div>
@if(session('errorLink'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorLink')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('successAdd'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{session('successAdd')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('successEdit'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{session('successEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('successDel'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{session('successDel')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('errorDel'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorDel')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<table class="table text-center">
    <thead class="table-dark sticky-top">
        <tr>
            <th class="col-2">Mã</th>
            <th class="col-8">Tên vai trò</th>
            <th class="col-1">Sửa</th>
            <th class="col-1">Xóa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($vaitro as $vaitro)
        <tr>
            <td>{{$vaitro->maVT}}</td>
            <td>{{$vaitro->tenVT}}</td>
            <td>
                <a href="{{route('vaitro.edit',$vaitro->maVT)}}" class="btn btn-sm btn-warning">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
            </td>
            <td>
                <form action="{{route('vaitro.destroy',$vaitro->maVT)}}" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa vai trò {{$vaitro->tenVT}} không?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Chưa có dữ liệu</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection