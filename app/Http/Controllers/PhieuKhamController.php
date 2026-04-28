<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\DichVu;
use App\Models\LeTan;
use App\Models\PhieuKham;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhieuKhamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->keyword;
        $phieukhams = PhieuKham::with(['benhNhan', 'bacSi'])->when($keyword, function ($query) use ($keyword) {
            $query->where('maPK', 'like', "%$keyword%")
                ->orWhereRelation('benhNhan', 'tenBN', 'like', "%$keyword%")
                ->orWhereRelation('benhNhan', 'sdtBN', 'like', "%$keyword%")
                ->orWhereRelation('benhNhan', 'email', 'like', "%$keyword%");
        })->get();
        return view('phieukham.phieukham-list', compact('phieukhams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $benhnhan = BenhNhan::all();
        $letan = Auth::user()->leTan;
        $bacsi = BacSi::where('trangThai', '1')->get();
        $dichvu = DichVu::all();
        return view('phieukham.add', compact('benhnhan', 'bacsi', 'dichvu', 'letan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $phieukham = PhieuKham::create([
                'ngayTao' => $request->ngayTao,
                'chuanDoan' => '',
                'phuongPhap' => '',
                'maBN' => $request->maBN,
                'maBS' => $request->maBS,
                'maLT' => $request->maLT,
            ]);
            return redirect()->route('phieukham.index')->with('successAdd', "Tạo phiếu khám $phieukham->maPK thành công !");
        } catch (QueryException $e) {
            return back()->with('errorAdd', "Tạo phiếu khám thất bại !");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PhieuKham $phieuKham)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $phieukham = PhieuKham::with('dichVu')->find($id);
        $benhnhan = BenhNhan::all();
        $letan = Auth::user()->leTan;
        $bacsi = BacSi::where('trangThai', 1)->get();
        $dichvu = DichVu::all();
        if (!$phieukham) {
            return redirect()->route('phieukham.index')
                ->with('errorLink', "Không tìm thấy phiếu khám có mã #$id!");
        }
        return view('phieukham.edit', compact('phieukham', 'benhnhan', 'bacsi', 'dichvu', 'letan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $phieukham = PhieuKham::find($id);

    try {
        if (Auth::user()->maVT == 1) {
            $trangThaiHienTai = $phieukham->trangThai;
            $trangThaiMoi = $trangThaiHienTai >= 2 ? $trangThaiHienTai : 1;

            $phieukham->update([
                'ngayTao'    => $request->ngayTao,
                'chuanDoan'  => $request->chuanDoan,
                'phuongPhap' => $request->phuongPhap,
                'trangThai'  => $trangThaiMoi,
                'maBN'       => $request->maBN,
                'maBS'       => $request->maBS,
                'maLT'       => $request->maLT,
            ]);
            if ($trangThaiHienTai < 2) {
                if ($request->has('maDV') && is_array($request->maDV) ) {
                    $dataSync = [];
                    foreach ($request->maDV as $index => $maDV) {
                        if (!empty($maDV)) {
                            $dvGoc = DichVu::find($maDV);
                            if ($dvGoc) {
                                $dataSync[$maDV] = [
                                    'chiPhi'  => $dvGoc->giaDV,
                                    'soLuong' => $request->soLuong[$index],
                                    'ghiChu'  => $request->ghiChu[$index] ?? '',
                                ];
                            }
                        }
                    }
                    $phieukham->dichVu()->sync($dataSync);
                } else {
                    $phieukham->dichVu()->detach();         
                }
            }
        }
        return redirect()->route('phieukham.index')
            ->with('successEdit', "Sửa phiếu khám $phieukham->maPK thành công !");

    } catch (QueryException $e) {
        return back()->with('errorEdit', 'Sửa phiếu khám thất bại, vui lòng kiểm tra lại !');
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $phieukham = PhieuKham::find($id);
        $mapk = $phieukham->maPK;
        if (!$phieukham) {
            return back()->with('error', 'Không thể xóa phiếu khám này.');
        }
        try {
            $phieukham->dichVu()->detach();
            $phieukham->delete();
            return redirect()->route('phieukham.index')->with('successDel', "Xóa phiếu khám $mapk thành công");
        } catch (QueryException $e) {
            return redirect()->route('phieukham.index')->with('errorDel', "Xóa phiếu khám $mapk thất bại. Chỉ có thể xóa khi ở trạng thái chờ khám và chờ thanh toán.");
        }
    }
    public function hoanthanh($id)
    {
        if (Auth::user()->maVT == 1) {
            $phieukham = PhieuKham::findOrFail($id);
            $phieukham->update([
                'trangThai' => 3
            ]);
            return back()->with('successDieuTri', "Phiếu khám #$phieukham->maPK đã hoàn thành");
        }
        return back()->with('errorDieuTri', "Bạn không có quyền thực hiện thao tác này.");
    }
}
