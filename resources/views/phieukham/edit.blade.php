@extends('layout.admin')

@section('body')
<div class="card shadow border-0 p-4 mt-3 mx-auto" style="max-width: 800px;">
    <h1 class="text-center text-primary mb-2">Sửa Thông Tin Phiếu Khám #{{$phieukham->maPK}}</h1>

    @if(session('errorEdit'))
    <div class="alert alert-danger alert-dimissible fade show" role="alert">
        {{session('errorEdit')}}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <form action="{{ route('phieukham.update', $phieukham->maPK) }}" method="post" class="form-val" novalidate>
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <input type="hidden" name="maBN" class="form-control" value="{{ $phieukham->maBN }}">
        </div>
        <div class="form-group mb-3">
            <label class="fw-bold">Tên bệnh nhân</label>
            <input type="text" class="form-control" value="{{ $phieukham->benhNhan->tenBN }}" readonly>
        </div>
        <div class="from-group mb-3">
            <input type="hidden" name="maBS" id="tenBS" value="{{$phieukham->maBS}}">
            <label for="maBS" class="fw-bold me-3 col-3">Bác sĩ phụ trách</label>
            <input type="text" class="form-control" value="{{$phieukham->bacSi->tenBS}}" readonly>
        </div>
        <div class="form-group mb-3">
            <label for="maLT" class="fw-bold me-4 col-3">Người lập phiếu:</label>{{$phieukham->leTan->tenLT}}
            <input type="hidden" name="maLT" id="maLT" value="{{$phieukham->maLT}}">
        </div>
        <div class="form-group mb-3">
            <label for="ngayTao" class="fw-bold">Ngày tạo</label>
            <input type="date" class="form-control" name="ngayTao" value="{{ $phieukham->ngayTao }}" required readonly>
        </div>
        <div class="form-group mb-3">
            <label for="chuanDoan" class="fw-bold">Chuẩn đoán</label>
            <textarea name="chuanDoan" class="form-control val" data-type="chuanDoan" rows="2" required {{ Auth::user()->maVT!=1 ? 'readonly' : '' }}>{{ $phieukham->chuanDoan }}</textarea>
            <span class="text-danger small"></span>
        </div>
        <div class="form-group mb-3">
            <label for="phuongPhap" class="fw-bold">Phương Pháp</label>
            <textarea name="phuongPhap" class="form-control val" data-type="phuongPhap" rows="2" required {{ Auth::user()->maVT!=1 ? 'readonly' : '' }}>{{ $phieukham->phuongPhap}}</textarea>
            <span class="text-danger small"></span>
        </div>

        <div class="card shadow mb-3">
            <table class="table text-dark">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="col-4">Dịch vụ</th>
                        <th class="col-2">Số lượng</th>
                        <th class="col-2">Đơn giá</th>
                        <th class="col-3">Ghi chú</th>
                        <th class="col-1">#</th>
                    </tr>
                </thead>
                <tbody id="dichvu-tbody">
                    @forelse($phieukham->dichVu as $dvDaChon)
                    <tr class="dichvu-row">
                        <td>
                            <select name="maDV[]" class="form-select form-select-sm chon-dv" onchange="tinhTienRow(this)" {{Auth::user()->maVT==2 ? 'disabled':''}}>
                                <option value="" data-price="0">-- Chọn --</option>
                                @foreach($dichvu as $dv)
                                <option value="{{ $dv->maDV }}" data-price="{{ $dv->giaDV }}" {{$dvDaChon->maDV==$dv->maDV ? 'selected':' '}}>
                                    {{ $dv->tenDV }}
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="soLuong[]" class="form-control form-control-sm text-center nhap-sl"
                                value="{{$dvDaChon->pivot->soLuong}}" min="1" oninput="tinhTienRow(this)" {{Auth::user()->maVT==2 ? 'readonly':''}}>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm fw-bold text-danger text-end nhap-gia"
                                value="{{ number_format($dvDaChon->pivot->chiPhi * $dvDaChon->pivot->soLuong) }}đ" data-value="{{ $dvDaChon->pivot->chiPhi }}" readonly style="background-color: #eee;">
                        </td>
                        <td>
                            <input type="text" name="ghiChu[]" class="form-control form-control-sm nhap-ghichu" placeholder="Ghi chú..."
                                value="{{$dvDaChon->pivot->ghiChu}}" {{Auth::user()->maVT==2 ? 'readonly':''}}>
                        </td>
                        <td>
                            @if(Auth::user()->maVT!=2)
                            <button type="button" class="btn btn-danger btn-sm" onclick="xoaDong(this)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr class="dichvu-row">
                        <td>
                            <select name="maDV[]" class="form-select form-select-sm chon-dv" onchange="tinhTienRow(this)">
                                <option value="" data-price="0">-- Chọn --</option>
                                @foreach($dichvu as $dv)
                                <option value="{{ $dv->maDV }}" data-price="{{ $dv->giaDV }}">{{ $dv->tenDV }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="soLuong[]" class="form-control form-control-sm text-center nhap-sl"
                                value="1" min="1" oninput="tinhTienRow(this)">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm fw-bold text-danger text-end nhap-gia "
                                value="0đ" data-value="0" readonly style="background-color: #eee;">
                        </td>
                        <td>
                            <input type="text" name="ghiChu[]" class="form-control form-control-sm nhap-ghichu" placeholder="Ghi chú...">
                        </td>
                        <td>
                            @if(Auth::user()->maVT !=2 )
                            <button type="button" class="btn btn-danger btn-sm" onclick="xoaDong(this)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-2 d-flex justify-content-between">
                @if(Auth::user()->maVT == 1 )
                <button type="button" class="btn btn-sm btn-primary" onclick="themDong()">
                    <i class="fa-solid fa-plus"></i> Thêm dịch vụ
                </button>
                @endif
                <div>
                    <table>
                        <tr>
                            <td class="fw-bold pe-2">Tổng số tiền: </td>
                            <td id="tong-tat-ca">{{number_format($phieukham->dichVu->sum('pivot.chiPhi'))}}đ</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            @if(Auth::user()->maVT==1)
            <button type="submit" class="btn btn-success px-5 me-2">Cập nhật thay đổi</button>
            @endif
            @if($phieukham->trangThai == 1 && Auth::user()->maVT==2)
            <button type="button" class="btn btn-primary me-2" onclick="moModalHoaDon()">Thanh toán</button>
            @endif
            <a href="{{ route('phieukham.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>

    <div class="modal fade" id="modalHoaDon" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{route('hoadon.store')}}" method="post">
                @csrf
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white py-2">
                        <h6 class="modal-title">Xác nhận thanh toán</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <input type="hidden" name="maPK" value="{{$phieukham->maPK}}">
                        <input type="hidden" name="maLT" value="{{ Auth::user()->leTan->maLT ?? '' }}">

                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Bệnh nhân:</span>
                            <span class="fw-bold text-dark">{{$phieukham->benhNhan->tenBN}}</span>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted fw-bold">TỔNG TIỀN DỊCH VỤ:</label>
                            <input type="text" id="modal-tong-tat-ca" class="form-control-plaintext fs-4 fw-bold text-primary" readonly>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small text-muted fw-bold">GIẢM GIÁ (VNĐ):</label>
                                <input type="number" name="giamGia" id="modal-giam-gia" class="form-control form-control-sm" value="0" oninput="tinhTongHoaDon()">
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-bold">PHƯƠNG THỨC:</label>
                                <select name="phuongThuc" class="form-select form-select-sm">
                                    <option value="Tiền mặt">Tiền mặt</option>
                                    <option value="Chuyển khoản">Chuyển khoản</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded text-center">
                            <label class="small text-muted fw-bold d-block">SỐ TIỀN CẦN THU</label>
                            <span id="modal-can-thu" class="h2 fw-bold text-danger mb-0">0đ</span>
                            <input type="hidden" name="tongTien" id="input-tongTien">
                        </div>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">XÁC NHẬN THANH TOÁN</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>  
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.dichvu-row').forEach(row => {
        const select = row.querySelector('.chon-dv');
        if (select && select.value !== "") {
            tinhTienRow(select); 
        }
    });
    tongTien();
});
    function themDong() {
        const dichVu = document.getElementById('dichvu-tbody');
        const dongCu = document.querySelector('.dichvu-row');

        const dongMoi = dongCu.cloneNode(true);
        dongMoi.querySelector('.chon-dv').value = "";
        dongMoi.querySelector('.nhap-sl').value = 1;
        dongMoi.querySelector('.nhap-gia').value = "0đ";
        dongMoi.querySelector('.nhap-ghichu').value = "";
        

        dichVu.appendChild(dongMoi);
    }

    function xoaDong(btn) {
        const rows = document.querySelectorAll('.dichvu-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
            tongTien();
        } else {
            alert("Phải có ít nhất một dòng dịch vụ!");
        }
    }

    function tinhTienRow(element) {
        const row = element.closest('tr');
        const dichVu = row.querySelector('.chon-dv');
        const nhapSL = row.querySelector('.nhap-sl');
        const nhapGia = row.querySelector('.nhap-gia');

        const giaGoc = dichVu.options[dichVu.selectedIndex].getAttribute('data-price') || 0;
        const soLuong = nhapSL.value || 0;
        const tong = giaGoc * soLuong;
        nhapGia.dataset.value = tong;
        nhapGia.value = new Intl.NumberFormat('vi-VN').format(tong) + 'đ';
        tongTien();
    }

    function tongTien() {
        let tongTienAll = 0;
        document.querySelectorAll('.nhap-gia').forEach(input => {
            tongTienAll += parseFloat(input.dataset.value) || 0;
        });
        const hienThi = document.getElementById('tong-tat-ca');
        if (hienThi) {
            hienThi.innerText = new Intl.NumberFormat('vi-VN').format(tongTienAll) + 'đ';
        }
    }
    function tinhTongHoaDon(){
        let tongTien=document.getElementById('modal-tong-tat-ca').value;
        let giamGia=parseInt(document.getElementById('modal-giam-gia').value) || 0;
        let tongTienSo = parseInt(tongTien.replace(/[^\d]/g, '')) || 0;
        let kq=tongTienSo-giamGia;
        document.getElementById('modal-can-thu').innerText=new Intl.NumberFormat('vi-VN').format(kq)+'đ';
        document.getElementById('input-tongTien').value=kq;
    }
    function moModalHoaDon() {
        let tongTien=document.getElementById('tong-tat-ca').innerText;
        document.getElementById('modal-tong-tat-ca').value=tongTien;
        tinhTongHoaDon();
        var myModal = new bootstrap.Modal(document.getElementById('modalHoaDon'));
        myModal.show();
    }
</script>