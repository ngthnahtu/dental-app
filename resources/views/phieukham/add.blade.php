@extends('layout.admin')

@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 600px;">
    <h1 class="text-center text-primary">Thêm Phiếu Khám Mới</h1>
    
    <form action="{{route('phieukham.store')}}" method="post" class="form-val" novalidate>
        @csrf

        <div class="form-group mb-3">
            <label for="ngayTao" class="fw-bold">Ngày Tạo</label>
            <input type="date" class="form-control" value="{{now()->format('Y-m-d')}}" name="ngayTao" required readonly>
        </div>

        <div class="form-group mb-3">
            <label for="maBN" class="fw-bold me-3 col-3" >Mã Bệnh Nhân</label>
            <select name="maBN" id="maBN" class="col- 6 border-1">
                @forelse($benhnhan as $bn)
                <option value="{{$bn->maBN}}">{{$bn->maBN}} - {{$bn->tenBN}}</option>
                @empty
                <option value="none">Không Có Dữ Liệu</option>
                @endforelse
            </select>
        </div>
        <div class="from-group mb-3">
            <label for="maBS" class="fw-bold me-3 col-3">Bác sĩ phụ trách</label>
            <select name="maBS" class="col- 6 border-1">
                @forelse($bacsi as $bs)
                <option value="{{$bs->maBS}}">{{$bs->maBS}} - {{$bs->tenBS}}</option>
                @empty
                <option value="none">Không Có Dữ Liệu</option>
                @endforelse
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="maLT" class="fw-bold me-4 col-3">Người lập phiếu: </label>{{$letan->tenLT}}
            <input type="hidden" name="maLT" id="maLT" value="{{$letan->maLT}}" >
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary px-5">Thêm mới</button>
            <a href="{{route('phieukham.index')}}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection