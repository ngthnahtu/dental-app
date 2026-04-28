<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DichVuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query=DichVu::query();
        if($request->filled('keyword')){
            $keyword=$request->keyword;
            $query->where('tenDV','like',"%$keyword%");
        }
        $dichvus=$query->get();
        return view('dichvu.dichvu-list',compact('dichvus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dichvu.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $dichvu=DichVu::create([
            'tenDV'=>$request->tenDV,
            'giaDV'=>$request->giaDV,
            'donViTinh'=>$request->donViTinh,
        ]);
        return redirect()->route('dichvu.index')->with('successAdd',"Thêm dịch vụ $request->tenDV thành công!");
        } catch (QueryException $e) {
            return back()->with('errorAdd',"Thêm dịch vụ thất bại!");
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(DichVu $dichVu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dichvu=DichVu::find($id);
        if (!$dichvu) {
        return redirect()->route('dichvu.index')
            ->with('errorLink', "Không tìm thấy dịch vụ có mã #$id!");
        }
        return view('dichvu.edit',compact('dichvu'));;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $dichvumoi=DichVu::find($id);
        try {
            $dichvumoi->update([
            'tenDV'=>$request->tenDV,
            'giaDV'=>$request->giaDV,
            'donViTinh'=>$request->donViTinh,
        ]);
        return redirect()->route('dichvu.index')->with('successEdit',"Cập nhật dịch vụ $request->tenDV thành công!");
        } catch (QueryException $e) {
            return back()->with('errorEdit',"Sửa dịch vụ thất bại!");
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dichvu=DichVu::find($id);
        $tenDV=$dichvu->tenDV;
        try {
            if($dichvu){
            $dichvu->delete();
            return redirect()->route('dichvu.index')->with('successDel',"Xóa dịch vụ $tenDV thành công!");
        }
        } catch (QueryException $e) {
            return back()->with('errorDel',"Xóa dịch vụ  $tenDV thất bại!");
        }
        
    }
}
