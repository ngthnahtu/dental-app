@extends('layout.admin')

@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px;">
    <h1 class="text-center text-primary mb-2">Thêm Dịch Vụ Mới</h1>
    @if(session('errorAdd'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorAdd')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <form action="{{ route('dichvu.store') }}" method="post" class="form-val" novalidate>
        @csrf
        <div class="form-group mb-3">
            <label for="tenDV" class="fw-bold">Tên Dịch Vụ</label>
            <input type="text" class="form-control val" data-type="nameDV" name="tenDV" placeholder="Ví dụ: Cạo vôi răng" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="giaDV" class="fw-bold">Giá Dịch Vụ (VNĐ)</label>
            <input type="number" class="form-control val" data-type="giaDV" name="giaDV" placeholder="Nhập số tiền" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="donViTinh" class="fw-bold">Đơn Vị Tính</label>
            <select name="donViTinh" class="form-control">
                <option value="Răng">Răng</option>
                <option value="Lần">Lần</option>
                <option value="Hàm">Hàm</option>
                <option value="Liệu trình">Liệu trình</option>
            </select>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary px-5">Lưu dịch vụ</button>
            <a href="{{ route('dichvu.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection