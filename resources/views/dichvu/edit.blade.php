@extends('layout.admin')

@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px;">
    <h1 class="text-center text-primary mb-2">Chỉnh Sửa Dịch Vụ</h1>
    @if(session('errorEdit'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <form action="{{ route('dichvu.update', $dichvu->maDV) }}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="tenDV" class="fw-bold">Tên Dịch Vụ</label>
            <input type="text" class="form-control val" data-type="nameDV" name="tenDV" value="{{ $dichvu->tenDV }}" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="giaDV" class="fw-bold">Giá Dịch Vụ (VNĐ)</label>
            <input type="number" class="form-control val" data-type="giaDV" name="giaDV" value="{{ $dichvu->giaDV }}" required>
            <span class="text-danger small"></span>
        </div>

        <div class="form-group mb-3">
            <label for="donViTinh" class="fw-bold">Đơn Vị Tính</label>
            <select name="donViTinh" class="form-control">
                <option value="Răng" {{ $dichvu->donViTinh == 'Răng' ? 'selected' : '' }}>Răng</option>
                <option value="Lần" {{ $dichvu->donViTinh == 'Lần' ? 'selected' : '' }}>Lần</option>
                <option value="Hàm" {{ $dichvu->donViTinh == 'Hàm' ? 'selected' : '' }}>Hàm</option>
                <option value="Liệu trình" {{ $dichvu->donViTinh == 'Liệu trình' ? 'selected' : '' }}>Liệu trình</option>
            </select>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success px-5">Cập nhật dịch vụ</button>
            <a href="{{ route('dichvu.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection