<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    use HasFactory;

    protected $table = 'asets';
    
    protected $fillable = [
        'nama_perangkat',
        'kode_aset',
        'kategori',
        'spesifikasi',
        'lokasi',
        'durasi_maksimal',
        'kondisi',
        'status'
    ];

    // Relasi ke tabel Peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'aset_id');
    }
}