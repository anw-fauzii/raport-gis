<?php

namespace Database\Seeders;

use App\Models\StandarLulusan\StandarLulusanKategori;
use Illuminate\Database\Seeder;

class KategoriStandarLulusan extends Seeder
{
    public function run()
    {
        $data = [
            ['judul' => 'Aqidah yang Lurus'],
            ['judul' => 'Melakukan Ibadah yang Benar'],
            ['judul' => 'Berkepribadian Matang dan Berakhlak Mulia'],
            ['judul' => 'Menjadi Pribadi yang Bersungguh-sungguh, Disiplin dan Mampu Mengendalikan Diri'],
            ['judul' => 'Memiliki Kemampuan Membaca, Menghafal dan Memahami Al Quran dengan Baik'],
            ['judul' => 'Memiliki Wawasan yang Luas'],
            ['judul' => 'Memiliki Keterampilan Hidup (<em>life skill</em>)'],
        ];

        foreach ($data as $item) {
            StandarLulusanKategori::create($item);
        }
    }
}
