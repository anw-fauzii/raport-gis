<?php

namespace App\Models\StandarLulusan;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RencanaStandarLulusan extends Model
{
    use HasFactory;
    protected $table = 'rencana_standar_lulusan';
    protected $fillable = [
        'kelas_id',
        'standar_lulusan_kompetensi_id',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function standar_lulusan_kompetensi()
    {
        return $this->belongsTo(StandarLulusanKompetensi::class);
    }
}
