<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use App\Models\PhieuKham;
use Illuminate\Http\Request;

class HoaDonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $keyword=$request->keyword;
        $hoadon=HoaDon::with(['phieuKham'])->when($keyword, function($query) use ($keyword) {
            $query->whereRelation('phieuKham.benhNhan','tenBN','like',"%$keyword%")
            ->orWhereRelation('phieuKham.benhNhan','sdtBN','like',"%$keyword%")
            ->orWhereRelation('phieuKham.benhNhan','email','like',"%$keyword%");
        })->get();
        return view('hoadon.hoadon-list',compact('hoadon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $hoadon=HoaDon::create([
            'tongTien'=>$request->tongTien,
            'phuongThuc'=>$request->phuongThuc,
            'maPK'=>$request->maPK,
            'maLT'=>$request->maLT,
        ]);
        PhieuKham::where('maPK',$request->maPK)->update([
            'trangThai'=>2
        ]);
        return redirect()->route('hoadon.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $hoadon=HoaDon::with([
            'phieuKham.benhNhan',
            'phieuKham.bacSi',
            'phieuKham.leTan',
            'phieuKham.dichVu'
            ])->find($id);
        if (!$hoadon) {
        return redirect()->route('hoadon.index')
            ->with('errorLink', "Không tìm thấy hóa đơn có mã #$id!");
        }
        return view('hoadon.hoadon-detail',compact('hoadon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HoaDon $hoaDon)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HoaDon $hoaDon)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HoaDon $hoaDon)
    {
        //
    }
}
