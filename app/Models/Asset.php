<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = ['nama', 'kategori_id', 'lokasi', 'kondisi', 'foto', 'pemilik_id'];

    public function pemilikUser()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public static $kondisis = [
        'Baik' => 'Baik',
        'Rusak' => 'Rusak',
        'Perlu Perbaikan' => 'Perlu Perbaikan',
        'Error' => 'Error',
    ];
}
