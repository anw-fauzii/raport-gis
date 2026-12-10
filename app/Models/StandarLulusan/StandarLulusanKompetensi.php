<?php

namespace App\Models\StandarLulusan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarLulusanKompetensi extends Model
{
    use HasFactory;
    protected $table = 'standar_lulusan_kompetensi';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'kompetensi',
    ];
    public function standar_lulusan_sub_kompetensi()
    {
        return $this->hasMany(StandarLulusanSubKompetensi::class);
    }

    public function nilai_standar_lulusan()
    {
        return $this->hasMany(NilaiStandarLulusan::class);
    }
}
