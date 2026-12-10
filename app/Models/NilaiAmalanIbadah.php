<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiAmalanIbadah extends Model
{
    use HasFactory;
    protected $table = 'nilai_amalan_ibadah';
    protected $fillable = [
        'anggota_kelas_id',
        'nilai_sholat',
        'nilai_tilawah',
        'deskripsi_sholat',
        'deskripsi_tilawah'
    ];

    public function anggota_kelas()
    {
        return $this->belongsTo(AnggotaKelas::class);
    }
}
