<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BacSiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = BacSi::query();
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('tenBS', 'like', "%$keyword%")
                ->orWhere('sdtBS', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%");
        }
        $bacsis = $query->get();
        return view('bacsi.bacsi-list', compact('bacsis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bacsi.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
        $user=User::create([
            'name'=>$request->tenBS,
            'email'=>$request->email,
            'password'=>Hash::make('123'),
            'trangThai'=>1,
            'maVT'=>1,  
        ]);
        $bacsi = BacSi::create([
            'tenBS' => $request->tenBS,
            'ngaySinh' => $request->ngaySinh,
            'gioiTinh' => $request->gioiTinh,
            'chuyenKhoa' => $request->chuyenKhoa,
            'gioiThieu' => $request->gioiThieu,
            'sdtBS' => $request->sdtBS,
            'diaChi' => $request->diaChi,
            'email' => $request->email,
            'maTK'=>$user->id,
        ]);
        return redirect()->route('bacsi.index')->with('successAdd',"Thêm bác sĩ $request->tenBS thành công!");
        }
        catch(QueryException $e){
            return back()->with('errorAdd',"Thêm bác sĩ $request->tenBS thất bại!");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BacSi $bacSi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bacsi = BacSi::find($id);
        if (!$bacsi) {
        return redirect()->route('bacsi.index')
            ->with('errorLink', "Không tìm thấy bác sĩ có mã #$id!");
        }
        return view('bacsi.edit', compact('bacsi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $bacsi = BacSi::find($id);
        try{
        $bacsi->update([
            'tenBS' => $request->tenBS,
            'ngaySinh' => $request->ngaySinh,
            'gioiTinh' => $request->gioiTinh,
            'chuyenKhoa' => $request->chuyenKhoa,
            'gioiThieu' => $request->gioiThieu,
            'sdtBS' => $request->sdtBS,
            'diaChi' => $request->diaChi,
            'email' => $request->email,
            'trangThai' => $request->trangThai,
        ]);
        if($bacsi->maTK){
            $user=User::find($bacsi->maTK);
                if($user){
                    $user->update([
                        'name'=>$request->tenBS,
                        'email'=>$request->email,
                        'trangThai'=>$request->trangThai,
                    ]);
                }
            }
        return redirect()->route('bacsi.index')->with('successEdit',"Cập nhật thông tin bác sĩ $request->tenBS thành công!");
        }
        catch(QueryException $e){
            return back()->with('errorEdit',"Cập nhật bác sĩ $request->tenBS thất bại. Vui lòng kiểm tra lại!");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $bacsi = BacSi::find($id);
        $tenBS=$bacsi->tenBS;
        try{
        if ($bacsi) {
            $bacsi->delete();
            return redirect()->route('bacsi.index')->with('successDel',"Xóa thông tin bác sĩ $tenBS thành công!");
        }
        }
        catch(QueryException $e){
            return back()->with('errorDel',"Xóa bác sĩ $tenBS thất bại!");
        }
    }
}
