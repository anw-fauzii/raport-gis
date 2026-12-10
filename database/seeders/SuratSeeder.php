<?php

namespace Database\Seeders;

use App\Models\Surat;
use Illuminate\Database\Seeder;

class SuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $surat = [
            'al-Mujadilah',
            'al-Hasyr',
            'al-Mumtahanah',
            'as-Saff',
            'al-Jumu\'ah',
            'al-Munafiqun',
            'at-Taghabun',
            'at-Talaq',
            'at-Tahrim',
            'al-Mulk',
            'al-Qalam',
            'al-Haqqah',
            'al-Ma\'arij',
            'Nuh',
            'al-Jinn',
            'al-Muzzammil',
            'al-Muddassir',
            'al-Qiyamah',
            'al-Insan',
            'al-Mursalat',
            'an-Naba',
            'an-Nazi\'at',
            'Abasa',
            'at-Takwir',
            'al-Infitar',
            'al-Mutaffifin',
            'al-Insyiqaq',
            'al-Buruj',
            'at-Tariq',
            'al-A\'la',
            'al-Ghashiyah',
            'al-Fajr',
            'al-Balad',
            'asy-Syams',
            'al-Lail',
            'ad-Duha',
            'al-Insyirah',
            'at-Tin',
            'al-Alaq',
            'al-Qadr',
            'al-Bayyinah',
            'az-Zalzalah',
            'al-Adiyat',
            'al-Qari\'ah',
            'at-Takatsur',
            'al-Asr',
            'al-Humazah',
            'al-Fil',
            'Quraish',
            'al-Ma\'un',
            'al-Kautsar',
            'al-Kafirun',
            'an-Nashr',
            'al-Lahab',
            'al-Ikhlas',
            'al-Falaq',
            'an-Nas',
        ];
        foreach ($surat as $nama) {
            Surat::insert([
                'nama_surat' => $nama,
            ]);
        }
    }
}
