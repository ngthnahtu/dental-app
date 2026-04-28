<?php

namespace App\Http\Controllers;

use App\Models\VaiTro;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class VaiTroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $vaitro=VaiTro::all();
        return view('vaitro.vaitro-list',compact('vaitro'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vaitro.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $vaitro=VaiTro::create([
            'tenVT'=>$request->tenVT,
        ]);
        return redirect()->route('vaitro.index')->with('successAdd',"Thêm vai trò $request->tenVT thành công!");;
        } catch (QueryException $e) {
            return back()->with('errorAdd',"Thêm vai trò $request->tenVT thất bại!");
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vaitro=VaiTro::find($id);
        if (!$vaitro) {
        return redirect()->route('vaitro.index')
            ->with('errorLink', "Không tìm thấy vai trò có mã #$id!");
        }
        return view('vaitro.edit',compact('vaitro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $vaitro=VaiTro::find($id);
        try {
            $vaitro->update([
            'tenVT'=>$request->tenVT,
        ]);
        return redirect()->route('vaitro.index')->with('successEdit',"Cập nhật vai trò $request->tenVT thành công!");
        } catch (QueryException $e) {
            return back()->with('errorEdit',"Cập nhật vai trò $request->tenVT thất bại!");
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vaitro=VaiTro::find($id);
        $ten=$vaitro->tenVT;
        try {
            if($vaitro){
            $vaitro->delete();
            return redirect()->route('vaitro.index')->with('successDel',"Xóa vai trò $ten thành công!");
        }
        } catch (QueryException $e) {
            return back()->with('errorDel',"Xóa vai trò $ten thất bại!");
        }
    }
}
