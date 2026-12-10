<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiT2Q extends Model
{
    use HasFactory;
    protected $table = 'nilai_t2q';
    protected $fillable = [
        'anggota_kelas_id',
        'tingkat',
        'tahsin_jilid',
        'tahsin_halaman',
        'tahsin_kekurangan',
        'tahsin_kelebihan',
        'tahsin_nilai',
    ];

    public function getKelebihanArrayAttribute()
    {
        if (!$this->tahsin_kelebihan) return [];
        // Ubah kata " serta " menjadi koma, lalu pecah (explode) menjadi array
        $string = str_replace(' serta ', ', ', $this->tahsin_kelebihan);
        return array_map('trim', explode(',', $string));
    }

    // Mengubah string Kekurangan kembali jadi array
    public function getKekuranganArrayAttribute()
    {
        if (!$this->tahsin_kekurangan) return [];
        // Ubah kata " serta " menjadi koma, lalu pecah (explode) menjadi array
        $string = str_replace(' serta ', ', ', $this->tahsin_kekurangan);
        return array_map('trim', explode(',', $string));
    }
}
