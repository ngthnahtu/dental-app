<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhieuKham extends Model
{
    protected $table='phieu_kham';
    protected $primaryKey = 'maPK';
    protected $fillable = ['ngayTao','chuanDoan','phuongPhap','trangThai','maBN','maBS','maLT',];
    public function benhNhan(){
        return $this->belongsTo(BenhNhan::class,'maBN','maBN');
    }
    public function bacSi(){
        return $this->belongsTo(BacSi::class,'maBS','maBS');
    }
    public function dichVu(){
        return $this->belongsToMany(DichVu::class,'ct_phieu_kham','maPK','maDV')->withPivot('chiPhi','soLuong','ghiChu');
    }
    public function leTan(){
        return $this->belongsTo(LeTan::class,'maLT','maLT');
    }
    public function hoaDon(){
        return $this->hasOne(HoaDon::class,'maPK','maPK');
    }
}
