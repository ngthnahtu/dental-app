@extends('layout.admin')

@section('body')
@if(session('errorEdit'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Lỗi: </strong>{{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px;">
    <h1 class="text-center text-primary">Sửa Thông Tin Bệnh Nhân</h1>

    <form action="{{ route('benhnhan.update', $benhnhan->maBN) }}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="tenBN" class="fw-bold">Tên Bệnh Nhân</label>
            <input type="text" class="form-control val" data-type="name" name="tenBN" value="{{ $benhnhan->tenBN }}" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="ngaySinh" class="fw-bold">Ngày sinh</label>
            <input type="date" class="form-control val" data-type="birth" name="ngaySinh" value="{{ $benhnhan->ngaySinh }}" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label class="d-block fw-bold">Giới tính</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gioiTinh" id="male" value="0" {{ $benhnhan->gioiTinh == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="male">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gioiTinh" id="female" value="1" {{ $benhnhan->gioiTinh == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="female">Nữ</label>
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="sdtBN" class="fw-bold">Số điện thoại</label>
            <input type="text" class="form-control val" data-type="phone" name="sdtBN" value="{{ $benhnhan->sdtBN }}">
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="email" class="fw-bold">Email</label>
            <input type="email" class="form-control val" data-type="email" name="email" value="{{ $benhnhan->email }}" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="diaChi" class="fw-bold">Địa chỉ</label>
            <textarea name="diaChi" class="form-control val" data-type="address" rows="2">{{ $benhnhan->diaChi }}</textarea>
            <span class="text-danger small"></span>
        </div>

        <!-- <div class="form-group mb-3">
            <label for="switch1" class="d-block fw-bold">Hoạt động</label>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="switch1" name="trangThai">
            </div>
        </div> -->

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success px-5">Lưu thay đổi</button>
            <a href="{{ route('benhnhan.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection