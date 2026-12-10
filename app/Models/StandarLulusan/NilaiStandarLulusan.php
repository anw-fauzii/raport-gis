<?php

namespace App\Models\StandarLulusan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiStandarLulusan extends Model
{
    use HasFactory;
    protected $table = 'standar_lulusan_nilai';
    protected $fillable = [
        'standar_lulusan_kompetensi_id',
        'anggota_kelas_id',
        'nilai',
    ];
}
