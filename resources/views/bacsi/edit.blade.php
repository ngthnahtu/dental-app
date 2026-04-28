@extends('layout.admin')
@section('body')
<div class="card shadow border-0 mt-3 mx-auto p-4" style="max-width: 600px">
    <h1 class="text-center text-primary mb-2">
        Sửa Thông Tin Bác Sĩ
    </h1>
    @if(session('errorEdit'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <form action="{{route('bacsi.update',$bacsi->maBS)}}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="tenBS" class="fw-bold">Tên bác sĩ</label>
            <input type="text" name="tenBS" class="form-control val" value="{{$bacsi->tenBS}}" data-type="name" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="ngaySinh" class="fw-bold">Ngày sinh</label>
            <input type="date" name="ngaySinh" class="form-control val" value="{{$bacsi->ngaySinh}}" data-type="birth" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="gioiTinh" class="fw-bold d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" value="0" class="form-check-input" id="nam" {{$bacsi->gioiTinh ==0 ?'checked':''}}>
                <label for="nam" class="form-check-label">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="gioiTinh" id="nu" value="1" class="form-check-input" {{$bacsi->gioiTinh ==1 ?'checked':''}}>
                <label for="nu" class="form-check-label">Nữ</label>
            </div>
        </div>
        <div class="form-group mb-3">
            <label for="chuyenKhoa" class="fw-bold">Chuyên khoa</label>
            <select name="chuyenKhoa" class="val" data-type="name">
                <option value="Tổng Quát" {{ $bacsi->chuyenKhoa == 'Tổng Quát' ? 'selected' : '' }}>Tổng Quát</option>
                <option value="Chỉnh Hình" {{ $bacsi->chuyenKhoa == 'Chỉnh Hình' ? 'selected' : '' }}>Chỉnh Hình</option>
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="gioiThieu" class="fw-bold">Giới thiệu</label>
            <textarea name="gioiThieu" class="form-control val" data-type="gioiThieu" placeholder="Nhập giới thiệu">{{$bacsi->gioiThieu}}</textarea>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="sdtBS" class="fw-bold">Số điện thoại</label>
            <input type="text" name="sdtBS" class="form-control val" data-type="phone" placeholder="Nhập số điện thoại" value="{{$bacsi->sdtBS}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="email" class="fw-bold">Email</label>
            <input type="text" name="email" class="form-control val" data-type="email" placeholder="Nhập email" value="{{$bacsi->email}}" required>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="diaChi" class="fw-bold">Địa chỉ</label>
            <textarea name="diaChi" class="form-control val"
                data-type="address" placeholder="Nhập địa chỉ">{{$bacsi->diaChi}}</textarea>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label class="d-block fw-bold">Trạng thái</label>
            <div class="form-check form-check-inline">
                <input type="radio" name="trangThai" id="on" class="form-check-input" value="1" {{$bacsi->trangThai==1?'checked':''}}>
                <label for="on" class="form-check-label">Đang hoạt động</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="trangThai" id="off" class="form-check-input" value="0" {{$bacsi->trangThai==0?'checked':''}}>
                <label for="off" class="form-check-label">Ngừng hoạt động</label>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success">Lưu thay đổi</button>
            <a href="{{route('bacsi.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection