<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DichVu extends Model
{
    protected $table = 'dich_vu';
    protected $primaryKey = 'maDV';
    protected $fillable = ['tenDV','giaDV','donViTinh',];
    public function phieuKhams(){
        return $this->belongsToMany(PhieuKham::class,'ct_phieu_kham','maDV','maPK')->withPivot('chiPhi','soLuong','ghiChu');
    }
}
