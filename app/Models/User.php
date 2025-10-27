<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',  // Jika menggunakan fitur enkripsi password
    ];

    // Relasi dengan Asset (jika pemiliknya adalah pengguna)
    public function assets()
    {
        return $this->hasMany(Asset::class, 'pemilik'); // Pastikan 'pemilik' adalah nama kolom yang benar
    }

    // Relasi dengan MaintenanceRequest
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class); // Relasi "hasMany", otomatis merujuk ke kolom 'user_id'
    }

    // Mengecek apakah user adalah super admin
    public function isSuperAdmin()
    {
        return $this->role === 'Super Admin';
    }
}
