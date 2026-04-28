<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BacSi extends Model
{
    protected $table = 'bac_si';
    protected $primaryKey = 'maBS';
    protected $fillable = ['tenBS', 'ngaySinh', 'gioiTinh', 'chuyenKhoa', 'gioiThieu', 'sdtBS', 'diaChi', 'email', 'trangThai', 'maTK'];
    public function phieuKhams()
    {
        return $this->hasMany(PhieuKham::class, 'maBS', 'maBS');
    }
    public function user()
    {
            return $this->belongsTo(User::class, 'maTK', 'id');
    }
}
