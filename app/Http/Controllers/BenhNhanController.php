<?php

namespace App\Http\Controllers;

use App\Models\BenhNhan;
use GuzzleHttp\Psr7\Query;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BenhNhanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = BenhNhan::query();
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('tenBN', 'like', "%$keyword%")
                ->orWhere('sdtBN', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%");
        }
        $benhnhans = $query->get();
        return view('benhnhan.benhnhan-list', compact('benhnhans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('benhnhan.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
        $benhnhan = BenhNhan::create([
            'tenBN' => $request->tenBN,
            'ngaySinh' => $request->ngaySinh,
            'gioiTinh' => $request->gioiTinh,
            'sdtBN' => $request->sdtBN,
            'diaChi' => $request->diaChi,
            'email' => $request->email,
        ]);
        return redirect()->route('benhnhan.index')->with('successAdd','Thêm bệnh nhân mới thành công');}
        catch(QueryException $e){
            return back()->with('errorAdd',"Thêm bệnh nhân mới thất bại");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BenhNhan $benhNhan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $benhnhan = BenhNhan::find($id);
        if (!$benhnhan) {
        return redirect()->route('benhnhan.index')
            ->with('errorLink', "Không tìm thấy bệnh nhân có mã #$id!");
        }
        return view('benhnhan.edit', compact('benhnhan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $benhNhanMoi = BenhNhan::find($id);
        try{
        $benhNhanMoi->update([
            'tenBN' => $request->tenBN,
            'ngaySinh' => $request->ngaySinh,
            'gioiTinh' => $request->gioiTinh,
            'sdtBN' => $request->sdtBN,
            'diaChi' => $request->diaChi,
            'email' => $request->email,
        ]);
        return redirect()->route('benhnhan.index')->with('successEdit',"Sửa thông tin bệnh nhân $benhNhanMoi->tenBN thành công !");
        }
        catch(QueryException $e){
            return back()->with('errorEdit',"Sửa thông tin bệnh nhân $benhNhanMoi->tenBN thất bại, Vui lòng kiểm tra lại");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $benhnhan = BenhNhan::find($id);
        $tenBN=$benhnhan->tenBN;
        if (!$benhnhan){
            return back()->with('error','Không tìm thấy bệnh nhân,');
        }
        try{
            $benhnhan->delete();
            return redirect()->route('benhnhan.index')->with('success',"Xóa bệnh nhân $tenBN thành công.");
        }
        catch (QueryException $e){
            return redirect()->route('benhnhan.index')->with('error',"Không thể xóa bệnh nhân $tenBN do liên quan tới phiếu khám.");
        }
    }
}
