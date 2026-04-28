@extends('layout.admin')
@section('body')
<div class="card shadow mx-auto mt-3 p-4" style="max-width: 400px;">
    <h1 class="text-center text-primary mb-2">Sửa Vai Trò</h1>
    @if(session('errorEdit'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <form action="{{route('vaitro.update',$vaitro->maVT)}}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')
        <div class="mt-3 mb-3">
            <label for="maVT" class="fw-bold">Mã: </label>
            <input type="text" name="maVT" id="maVT" class="form-control" value="{{$vaitro->maVT}}" readonly>
        </div>
        <div class="form-group mt-3 mb-3">
            <label for="tenVT" class="fw-bold">Tên vai trò: </label>
            <input type="text" name="tenVT" id="tenVT" class="form-control val" data-type="tenVT" value="{{$vaitro->tenVT}}">
            <span class="text-danger small"></span>
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Lưu thông tin</button>
            <a href="{{route('vaitro.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection