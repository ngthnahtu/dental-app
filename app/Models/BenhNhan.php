<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenhNhan extends Model
{
    protected $table='benh_nhan';
    protected $primaryKey = 'maBN';
    protected $fillable = ['tenBN','ngaySinh','gioiTinh','sdtBN','diaChi','email','maTK',];
    public function phieuKhams(){
        return $this->hasMany(PhieuKham::class,'maBN','maBN');
    }
}
