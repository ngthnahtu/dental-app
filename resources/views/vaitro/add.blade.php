@extends('layout.admin')
@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 400px;">
    <h1 class="text-primary text-center mb-3">Thêm Vai Trò Mới</h1>
    @if(session('errorAdd'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorAdd')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <form action="{{route('vaitro.store')}}" method="post" class="form-val" novalidate>
        @csrf
        <div class="form-group mb-3">
            <label for="tenVT" class="fw-bold">Tên vai trò</label>
            <input type="text" class="form-control val" data-type="tenVT" name="tenVT" required>
            <span class="text-danger small"></span>
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Thêm mới</button>
            <a href="{{route('vaitro.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection