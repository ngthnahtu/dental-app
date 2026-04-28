@extends('layout.admin')
@section('body')
<a href="{{route('letan.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-primary text-center mb-3">Quản Lý Lễ Tân</h1>
</a>
<div class="d-flex justify-content-between mb-3">
    <a href="{{route('letan.create')}}" class="btn btn-primary">Thêm Lễ Tân Mới</a>
    <form action="{{route('letan.index')}}" method="GET" class="d-flex">'
        <input type="text" class="form-control me-2" name="keyword" placeholder="Nhập tên, SĐT hoặc email..."
            value="{{request('keyword')}}">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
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
            <th>Tên</th>
            <th>Ngày Sinh</th>
            <th>Giới Tính</th>
            <th>SĐT</th>
            <th>Địa Chỉ</th>
            <th>Email</th>
            <th>Trạng Thái</th>
            <th>Sửa</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($letans as $letan)
        <tr>
            <td>{{$letan->maLT}}</td>
            <td>{{$letan->tenLT}}</td>
            <td>{{$letan->ngaySinh}}</td>
            <td>{{$letan->gioiTinh ==0 ? 'Nam':'Nữ' }}</td>
            <td>{{$letan->sdtLT}}</td>
            <td>{{$letan->diaChi}}</td>
            <td>{{$letan->email}}</td>
            <td>{{$letan->trangThai==1 ?'Đang hoạt động':'Ngưng hoạt động'}}</td>
            <td>
                <a href="{{route('letan.edit',$letan->maLT)}}" class="btn btn-sm btn-warning">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
            </td>
            <td>
                <form action="{{route('letan.destroy',$letan->maLT)}}" method="post"
                    onsubmit="return confirm('Bạn có chắc muốn xóa lễ tân {{$letan->tenLT}} ?')">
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
            <td colspan="10">Không có dữ liệu</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection