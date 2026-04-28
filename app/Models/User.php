<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Thêm 2 thư viện này để làm Relationship (Nối bảng)
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 0;
    public const ROLE_BACSI = 1;
    public const ROLE_LETAN = 2;

    protected $fillable = [
        'name',
        'email',
        'password',
        'trangThai',
        'maVT',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trangThai' => 'integer',
            'maVT' => 'integer',
        ];
    }

    public function vaiTro(): BelongsTo
    {
        return $this->belongsTo(VaiTro::class, 'maVT', 'maVT');
    }

    public function bacSi(): HasOne
    {
        return $this->hasOne(BacSi::class, 'maTK', 'id');
    }
    public function leTan(): HasOne {
        return $this->hasOne(LeTan::class,'maTK','id');
    }
}