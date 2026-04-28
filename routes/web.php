<?php

use App\Http\Controllers\BacSiController;
use App\Http\Controllers\BenhNhanController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeTanController;
use App\Http\Controllers\PhieuKhamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VaiTroController;
use App\Models\BenhNhan;
use App\Models\PhieuKham;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('bacsi',BacSiController::class);
    Route::resource('benhnhan',BenhNhanController::class);
    Route::resource('dichvu',DichVuController::class);
    Route::resource('letan',LeTanController::class);
    Route::resource('phieukham',PhieuKhamController::class);
    Route::resource('vaitro',VaiTroController::class);
    Route::resource('hoadon',HoaDonController::class);
    Route::get('/phieukham/{id}/hoanthanh',[PhieuKhamController::class,'hoanthanh'])->name('phieukham.hoanthanh');
});

require __DIR__.'/auth.php';
Route::fallback(function(){
    if (Auth::check()) {
        return redirect()->route('dashboard')->with('errorLinkHome', 'Đường dẫn không tồn tại hoặc bạn không có quyền truy cập!');
    }
    return redirect('/')->with('errorLinkHome', 'Trang bạn tìm kiếm không tồn tại.');
});