<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiTahfidz extends Model
{
    use HasFactory;
    protected $table = 'nilai_tahfidz';
    protected $fillable = [
        'anggota_kelas_id',
        'tingkat',
        'tahfidz_surah',
        'tahfidz_kelebihan',
        'tahfidz_kekurangan',
        'tahfidz_nilai',
    ];

    public function getKelebihanArrayAttribute()
    {
        if (!$this->tahfidz_kelebihan) return [];
        // Ubah kata " dan " menjadi koma, lalu pecah (explode) menjadi array
        $string = str_replace(' dan ', ', ', $this->tahfidz_kelebihan);
        return array_map('trim', explode(',', $string));
    }

    // Mengubah string Kekurangan kembali jadi array
    public function getKekuranganArrayAttribute()
    {
        if (!$this->tahfidz_kekurangan) return [];
        // Ubah kata " dan " menjadi koma, lalu pecah (explode) menjadi array
        $string = str_replace(' dan ', ', ', $this->tahfidz_kekurangan);
        return array_map('trim', explode(',', $string));
    }
}
