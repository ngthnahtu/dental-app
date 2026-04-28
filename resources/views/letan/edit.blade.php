@extends('layout.admin')
@section('body')
<div class="card shadow border-0 mt-3 mx-auto p-4" style="max-width: 600px">
    <h1 class="text-center text-primary mb-2">
        Sửa Thông Tin Lễ Tân
    </h1>
    @if(session('errorEdit'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <form action="{{route('letan.update',$letan->maLT)}}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="tenLT" class="fw-bold">Tên lễ tân</label>
            <input type="text" name="tenLT" class="form-control val" data-type="name" value="{{$letan->tenLT}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="ngaySinh" class="fw-bold">Ngày sinh</label>
            <input type="date" name="ngaySinh" class="form-control val" data-type="birth" value="{{$letan->ngaySinh}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="gioiTinh" class="fw-bold d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" value="0" class="form-check-input" id="nam" {{$letan->gioiTinh ==0 ?'checked':''}}>
                <label for="nam" class="form-check-label">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" id="nu" value="1" class="form-check-input" {{$letan->gioiTinh ==1 ?'checked':''}}>
                <label for="nu" class="form-check-label">Nữ</label>
            </div>
        </div>
        <div class="form-group mb-3">
            <label for="sdtLT" class="fw-bold">Số điện thoại</label>
            <input type="text" name="sdtLT" class="form-control val" data-type="phone" placeholder="Nhập số điện thoại" value="{{$letan->sdtLT}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="email" class="fw-bold">Email</label>
            <input type="text" name="email" class="form-control val" data-type="email" placeholder="Nhập email" value="{{$letan->email}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="diaChi" class="fw-bold">Địa chỉ</label>
            <textarea name="diaChi" class="form-control val" data-type="address" placeholder="Nhập địa chỉ">{{$letan->diaChi}}</textarea>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label class="d-block fw-bold">Trạng thái</label>
            <div class="form-check form-check-inline">
                <input type="radio" name="trangThai" id="on" class="form-check-input" value="1" {{$letan->trangThai==1?'checked':''}}>
                <label for="on" class="form-check-label">Đang hoạt động</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="trangThai" id="off" class="form-check-input" value="0" {{$letan->trangThai==0?'checked':''}}>
                <label for="off" class="form-check-label">Ngừng hoạt động</label>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success">Lưu thay đổi</button>
            <a href="{{route('letan.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection