<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    protected $table='hoa_don';
    protected $primaryKey = 'maHD';
    protected $fillable = ['tongTien','trangThai','phuongThuc','maPK','maLT'];
    public function phieuKham(){
        return $this->belongsTo(PhieuKham::class,'maPK','maPK');
    }
    public function leTan() {
    return $this->belongsTo(LeTan::class, 'maLT', 'maLT');
}
}
