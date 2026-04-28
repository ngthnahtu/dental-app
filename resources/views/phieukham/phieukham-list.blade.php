@extends('layout.admin')
@section('body')
<a href="{{route('phieukham.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-primary text-center mb-3">Quản Lý Phiếu Khám</h1>
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    @if(Auth::user()->maVT==2)
    <a href="{{route('phieukham.create')}}" class="btn btn-primary mb-3">Thêm Phiếu Khám Mới</a>
    @endif
    <form method="GET" action="{{ route('phieukham.index') }}" class="d-flex">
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
@if(session('errorDel'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorDel')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('successAdd'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{session('successAdd')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('successEdit'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{session('successEdit')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('successDel'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{session('successDel')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@if(session('successDieuTri'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{session('successDieuTri')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@if(session('errorDieuTri'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorDieuTri')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@endif
@endif
<table class="table text-center">
    <thead class="table-dark sticky-top">
        <tr>
            <th>Mã</th>
            <th>Bác Sĩ</th>
            <th>Mã Bệnh Nhân</th>
            <th>Bệnh Nhân</th>
            <th>Ngày Tạo</th>
            <th>Trạng Thái</th>
            <th>...</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($phieukhams as $pk)
        <tr>
            <td>{{$pk->maPK}}</td>
            <td>{{$pk->bacSi->tenBS}}</td>
            <td>{{$pk->maBN}}</td>
            <td>{{$pk->benhNhan->tenBN}}</td>
            <td>{{$pk->ngayTao}}</td>
            <td>
                @if($pk->trangThai==0)
                    Chờ Khám
                @elseif($pk->trangThai==1)
                    Chờ Thanh toán
                @elseif($pk->trangThai==2)
                    Đang điều trị
                @else
                    Hoàn thành
                @endif
            </td>
            <td> 
                @if(Auth::user()->maVT==1)
                    @if($pk->trangThai==0)
                    <a href="{{ route('phieukham.edit', $pk->maPK) }}" class="btn btn-sm btn-warning">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    @elseif($pk->trangThai==2)
                        <a href="{{route('phieukham.hoanthanh',$pk->maPK)}}" class="btn btn-success btn-sm"
                         onclick="return confirm('Xác nhận hoàn thành điều trị ?')">Hoàn Thành</a>
                    @endif
                @elseif (Auth::user()->maVT ==2 && $pk->trangThai==1)
                    <a href="{{route('phieukham.edit',$pk->maPK)}}" class="btn btn-success btn-sm" 
                    onclick="return confirm('Kiểm tra thông tin chính xác trước khi thanh toán')">Thanh Toán</a>
                @else
                    ...
                @endif
            </td>
            <td>
                <form action="{{ route('phieukham.destroy', $pk->maPK) }}" method="POST"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa phiếu khám {{ $pk->maPK }}?')">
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
            <td colspan="8">
                Không có dữ liệu
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection