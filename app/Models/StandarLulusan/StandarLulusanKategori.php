<?php

namespace App\Models\StandarLulusan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarLulusanKategori extends Model
{
    use HasFactory;
    protected $table = 'standar_lulusan_kategori';

    protected $fillable = [
        'judul',
    ];

    public function standar_lulusan_kompetensi()
    {
        return $this->hasMany(StandarLulusanKompetensi::class);
    }

}
