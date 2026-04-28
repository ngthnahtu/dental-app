@extends('layout.admin')

@section('body')
@if(session('errorAdd'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Lỗi: </strong>{{session('errorAdd')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px; ">
    <h1 class="text-center text-primary">Thêm Bệnh Nhân Mới</h1>
    
    <form action="{{route('benhnhan.store')}}" method="post" class="form-val" novalidate>
        @csrf

        <div class="form-group mb-3">
            <label for="tenBN" class="fw-bold">Tên bệnh nhân</label>
            <input type="text" class="form-control val" name="tenBN" data-type="name" required placeholder="Nhập tên bệnh nhân">
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="ngaySinh" class="fw-bold">Ngày sinh</label>
            <input type="date" class="form-control val" data-type="birth" name="ngaySinh" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label class="d-block fw-bold">Giới tính</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gioiTinh" id="male" value="0" checked>
                <label class="form-check-label" for="male">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gioiTinh" id="female" value="1">
                <label class="form-check-label" for="female">Nữ</label>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="sdtBN" class="fw-bold">Số điện thoại</label>
            <input type="text" class="form-control val" data-type="phone" name="sdtBN" placeholder="Nhập số điện thoại">
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="email" class="fw-bold">Email</label>
            <input type="email" class="form-control val" data-type="email" name="email" required placeholder="Nhập email">
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="diaChi" class="fw-bold">Địa chỉ</label>
            <textarea name="diaChi" class="form-control val" data-type="address" rows="2" placeholder="Nhập địa chỉ"></textarea>
            <span class="text-danger small"></span>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary px-5">Thêm mới</button>
            <a href="{{route('benhnhan.index')}}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection