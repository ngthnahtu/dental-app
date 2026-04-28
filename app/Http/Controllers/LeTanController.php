<?php

namespace App\Http\Controllers;

use App\Models\LeTan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LeTanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query=LeTan::query();
        if($request->filled('keyword')){
            $keyword=$request->keyword;
            $query->where('tenLT','like',"%$keyword%")
                ->orWhere('sdtLT','like',"%$keyword%")
                ->orWhere('email','like',"%$keyword%");
        }
        $letans=$query->get();
        return view('letan.letan-list',compact('letans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('letan.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $user=User::create([
                'name'=>$request->tenLT,
                'email'=>$request->email,
                'password'=>Hash::make('123'),
                'trangThai'=>1,
               'maVT'=>2,
            ]);
            $letan=LeTan::create([
                'tenLT'=>$request->tenLT,
                'ngaySinh'=>$request->ngaySinh,
                'gioiTinh'=>$request->gioiTinh,
                'sdtLT'=>$request->sdtLT,
                'diaChi'=>$request->diaChi,
                'email'=>$request->email,
                'maTK'=>$user->id,
            ]);
        return redirect()->route('letan.index')->with('successAdd',"Thêm lễ tân $request->tenLT thành công !");
        }
        catch(QueryException $e){
            return back()->with('errorAdd','Thêm lễ tân mới thất bại');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(LeTan $leTan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $letan=LeTan::find($id);
        if (!$letan) {
        return redirect()->route('letan.index')
            ->with('errorLink', "Không tìm thấy lễ tân có mã #$id!");
        }
        return view('letan.edit',compact('letan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $letan=LeTan::find($id);
        try{
        $letan->update([
            'tenLT'=>$request->tenLT,
            'ngaySinh'=>$request->ngaySinh,
            'gioiTinh'=>$request->gioiTinh,
            'sdtLT'=>$request->sdtLT,
            'diaChi'=>$request->diaChi,
            'email'=>$request->email,
            'trangThai'=>$request->trangThai,
        ]);
        if($letan->maTK){
            $user=User::find($letan->maTK);
            if($user){
                $user->update([
                    'name'=>$request->tenLT,
                    'email'=>$request->email,
                    'trangThai'=>$request->trangThai,
                ]);
            }
        }
        return redirect()->route('letan.index')->with('successEdit',"Cập nhật lễ tân $request->tenLT thành công !");
        }
        catch(QueryException $e) {
            return back()->with('errorEdit',"Cập nhật lễ tân $request->tenLT thất bại. Vui lòng kiểm tra lại !");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $letan=LeTan::find($id);
        $tenLT=$letan->tenLT;
        try{
            if($letan){
                $letan->delete();
                return redirect()->route('letan.index')->with('successDel',"Xóa lễ tân $tenLT thành công !");
            }
        }
        catch(QueryException $e){
            return back()->with('errorDel',"Xóa $tenLT thất bại!");
        }
    }
}
