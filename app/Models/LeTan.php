<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeTan extends Model
{
    protected $table='le_tan';
    protected $primaryKey = 'maLT';
    protected $fillable = ['tenLT','ngaySinh','gioiTinh','sdtLT','diaChi','email','trangThai','maTK'];
    public function phieuKham(){
        return $this->hasMany(PhieuKham::class,'maLT','maLT');
    }
    public function user()
    {
            return $this->belongsTo(User::class, 'maTK', 'id');
    }
}
