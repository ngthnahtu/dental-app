@extends('layout.admin')
@section('body')
<div class="container mt-4">
    @if(session('errorLink'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{session('errorLink')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <div class="card shadow border-0 p-5 mx-auto" style="max-width: 800px;" id="areaToPrint">
        <div class="text-center mb-4">
            <h2 class="text-primary fw-bold">NHA KHOA DENTAL</h2>
            <p>Địa chỉ: 180 Cao Lỗ, phường Chánh Hưng, TP. Hồ Chí Minh | SĐT: 090 232 1704</p>
            <hr>
            <h4 class="fw-bold">HÓA ĐƠN CHI TIẾT</h4>
            <p>Mã hóa đơn: <b>#{{ $hoadon->maHD }}</b></p>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <p><b>Bệnh nhân:</b> {{ $hoadon->phieuKham->benhNhan->tenBN }}</p>
                <p><b>Bác sĩ phụ trách:</b> {{ $hoadon->phieuKham->bacSi->tenBS }}</p>
            </div>
            <div class="col-6 text-end">
                <p><b>Ngày lập:</b> {{ $hoadon->created_at->format('d/m/Y H:i') }}</p>
                <p><b>Người lập:</b> {{ $hoadon->phieuKham->leTan->tenLT }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light text-center">
                <tr>
                    <th>Tên dịch vụ</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hoadon->phieuKham->dichVu as $dv)
                <tr>
                    <td>{{ $dv->tenDV }}</td>
                    <td class="text-center">{{ $dv->pivot->soLuong }}</td>
                    <td class="text-end">{{ number_format($dv->pivot->chiPhi) }}đ</td>
                    <td class="text-end">{{ number_format($dv->pivot->chiPhi * $dv->pivot->soLuong) }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end mt-4">
            <h5><b>Tổng tiền dịch vụ:</b> {{ number_format($hoadon->phieuKham->dichVu->sum(fn($dv) => $dv->pivot->chiPhi * $dv->pivot->soLuong)) }}đ</h5>
            <h4 class="text-danger fw-bold">TỔNG THANH TOÁN: {{ number_format($hoadon->tongTien) }}đ</h4>
            <p class="fst-italic">Phương thức: {{ $hoadon->phuongThuc }}</p>
        </div>
    </div>

    <div class="text-center mt-3">
        <button onclick="window.print()" class="btn btn-primary px-4"><i class="fa-solid fa-print"></i> In hóa đơn</button>
        <a href="{{ route('hoadon.index') }}" class="btn btn-secondary px-4">Quay lại</a>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #areaToPrint,
        #areaToPrint * {
            visibility: visible;
        }

        #areaToPrint {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection