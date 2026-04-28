@extends('layout.admin')
@section('body')

<a href="{{route('benhnhan.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-center text-primary mb-3">Quản Lý Bệnh Nhân</h1>
</a>
<div class="d-flex justify-content-between align-items-center mb-3">
    @if(Auth::user()->maVT==0 || Auth::user()->maVT==2)
    <a href="{{route('benhnhan.create')}}" class="btn btn-primary">Thêm Bệnh Nhân Mới</a>
    @endif
    <form method="GET" action="{{ route('benhnhan.index') }}" class="d-flex">
        <input type="text" name="keyword" class="form-control me-2"
            placeholder="Nhập tên, SĐT hoặc email..."
            value="{{ request('keyword') }}">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
</div>
@if(session('errorLink'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorLink')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Lỗi: </strong>{{session('error')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('successAdd'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('successAdd') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
            <th>Giới tính</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Email</th>
            <th>Sửa</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($benhnhans as $bn)
        <tr>
            <td>{{$bn->maBN}}</td>
            <td>{{$bn->tenBN}}</td>
            <td>{{$bn->ngaySinh}}</td>
            <td>{{$bn->gioiTinh == 0 ? 'Nam':'Nữ'}}</td>
            <td>{{$bn->sdtBN}}</td>
            <td>{{$bn->diaChi}}</td>
            <td>{{$bn->email}}</td>
            <td>
                <a href="{{ route('benhnhan.edit', $bn->maBN) }}" class="btn btn-sm btn-warning">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
            </td>

            <td>
                <form action="{{ route('benhnhan.destroy', $bn->maBN) }}" method="POST"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa bệnh nhân {{ $bn->tenBN }}?')">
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
            <td colspan="9">
                Không có dữ liệu
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection