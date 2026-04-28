@extends('layout.admin')
@section('body')
<a href="{{route('hoadon.index')}}" class="text-decoration-none">
    <h1 class="card shadow border-0 p-4 mt-3 text-primary text-center mb-3">Quản Lý Hóa Đơn</h1>
</a>
<div>
    <form action="{{route('hoadon.index')}}" class="d-flex mb-2" method="get" style="max-width: 300px;">
        <input type="text" class="form-control me-2" name="keyword" id="keyword" value="{{request('keyword')}}" placeholder="Nhập tên, email, số điện thoại..">
        <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
</div>
@if(session('errorLink'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('errorLink')}}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
<table class="table text-center">
    <thead class="table-dark sticky-top">
        <tr>
            <th>Mã</th>
            <th>Tên Bệnh Nhân</th>
            <th>Ngày Lập</th>
            <th>Phương Thức</th>
            <th>Tổng Tiền</th>
            <th>Trạng Thái</th>
            <th>#</th>
        </tr>
    </thead>
    @forelse($hoadon as $hoadon)
    <tr>
        <td>{{$hoadon->maHD}}</td>
        <td>{{$hoadon->phieuKham->benhNhan->tenBN}}</td>
        <td>{{$hoadon->created_at}}</td>
        <td>{{$hoadon->phuongThuc}}</td>
        <td>{{$hoadon->tongTien}}</td>
        <td>{{$hoadon->trangThai==1 ?'Đã thanh toán':'Chưa thanh toán'}}</td>
        <td>
            <a href="{{route('hoadon.show',$hoadon->maHD)}}" class="btn btn-sm">
                <i class="fa-solid fa-eye"></i>
            </a>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="10">Không có dữ liệu</td>
    </tr>
    @endforelse
</table>
@endsection