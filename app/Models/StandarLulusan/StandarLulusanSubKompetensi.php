<?php

namespace App\Models\StandarLulusan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarLulusanSubKompetensi extends Model
{
    use HasFactory;
        protected $table = 'standar_lulusan_sub_kompetensi';

    protected $fillable = [
        'standar_lulusan_kategori_id',
        'standar_lulusan_kompetensi_id',
        'sub_kompetensi',
        'jenjang',
        'semester',
    ];

    public function standar_lulusan_kategori()
    {
        return $this->belongsTo(StandarLulusanKategori::class);
    }
    public function standar_lulusan_kompetensi()
    {
        return $this->belongsTo(StandarLulusanKompetensi::class);
    }
}
