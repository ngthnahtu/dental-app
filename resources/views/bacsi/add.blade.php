@extends('layout.admin')
@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px">
    <h1 class="text-center text-primary mb-2">Thêm Bác Sĩ Mới</h1>
    @if(session('errorAdd'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorAdd')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <form action="{{route('bacsi.store')}}" method="post" class="form-val" novalidate>
        @csrf
        <div class="form-group mb-3">
            <label for="tenBS" class="fw-bold">Tên bác sĩ</label>
            <input type="text" name="tenBS" class="form-control val" data-type="name" required placeholder="Nhập tên bác sĩ">
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="ngaySinh" class="fw-bold">Ngày sinh</label>
            <input type="date" name="ngaySinh" class="form-control val" data-type="birth" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="gioiTinh" class="fw-bold d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" value="0" class="form-check-input" id="nam" checked>
                <label for="nam" class="form-check-label">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" id="nu" value="1" class="form-check-input">
                <label for="nu" class="form-check-label">Nữ</label>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="chuyenKhoa" class="fw-bold">Chuyên khoa</label>
            <select name="chuyenKhoa" class="val" data-type="chuyenKhoa">
                <option value="Tổng Quát">Tổng Quát</option>
                <option value="Chỉnh Hình">Chỉnh hình</option>
            </select>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="gioiThieu" class="fw-bold">Giới thiệu</label>
            <textarea name="gioiThieu" class="form-control val" data-type="gioiThieu" placeholder="Nhập giới thiệu"></textarea>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="sdtBS" class="fw-bold">Số điện thoại</label>
            <input type="text" name="sdtBS" class="form-control val" data-type="phone" placeholder="Nhập số điện thoại" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="diaChi" class="fw-bold">Địa chỉ</label>
            <textarea name="diaChi" class="form-control val" data-type="address" placeholder="Nhập địa chỉ" required></textarea>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="email" class="fw-bold">Email</label>
            <input type="text" name="email" class="form-control val" data-type="email" placeholder="Nhập email" required>
            <span class="text-danger small"></span>
        </div>
        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary">Thêm mới</button>
            <a href="{{route('bacsi.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection