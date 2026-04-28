@extends('layout.admin')
@section('body')
<a href="{{route('dichvu.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-center text-primary mb-3">Quản Lý Dịch Vụ</h1>
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{route('dichvu.create')}}" class="btn btn-primary mb-3">Thêm Dịch Vụ Mới</a>
    <form method="GET" action="{{ route('dichvu.index') }}" class="d-flex">
        <input type="text" name="keyword" class="form-control me-2"
            placeholder="Nhập tên dịch vụ..."
            value="{{ request('keyword') }}">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
</div>
@if(session('errorLink'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorLink')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('errorDel'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorDel')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('successDel'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{session('successDel')}}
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

<table class="table text-center">
    <thead class="table-dark sticky-top">
        <tr>
            <th>Mã</th>
            <th>Tên Dịch Vụ</th>
            <th>Giá</th>
            <th>Đơn Vị</th>
            <th>Sửa</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dichvus as $dv)
        <tr>
            <td>{{$dv->maDV}}</td>
            <td>{{$dv->tenDV}}</td>
            <td>{{$dv->giaDV}}</td>
            <td>{{$dv->donViTinh}}</td>
            <td><a href="{{route('dichvu.edit',$dv->maDV)}}" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square"></i></a></td>
            <td>
                <form action="{{route('dichvu.destroy',$dv->maDV)}}" method="POST"
                    onsubmit="return confirm('Bạn có muốn xóa dịch vụ {{$dv->tenDV}}? ')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">
                Không có dữ liệu
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection