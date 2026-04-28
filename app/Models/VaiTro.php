<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaiTro extends Model
{
    protected $table='vai_tro';
    protected $primaryKey = 'maVT';
    protected $fillable = ['tenVT'];
    public function user(){
        return $this->hasMany(User::class,'maVT','maVT');
    }
}
