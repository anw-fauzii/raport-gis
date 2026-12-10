<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\StandarLulusan\NilaiStandarLulusan;
use App\Models\StandarLulusan\RencanaStandarLulusan;
use App\Models\StandarLulusan\StandarLulusanKategori;
use App\Models\Tapel;
use Illuminate\Support\Facades\Auth;

class RencanaStandarLulusanController extends Controller
{
    public function index()
    {
        $title = "Standar Lulusan Kompetensi";

        $tapel = Tapel::latest()->first();
        $guru = Guru::where('user_id', Auth::id())->first();
        $kelas = Kelas::where('guru_id', $guru->id)->latest()->first();

        $jenjang = $kelas->tingkatan_kelas;
        $semester = $tapel->semester;

        $data = StandarLulusanKategori::with([
                'standar_lulusan_kompetensi' => function ($q) use ($jenjang, $semester) {
                    $q->whereHas('standar_lulusan_sub_kompetensi', function ($sub) use ($jenjang, $semester) {
                        $sub->where('jenjang', $jenjang)
                            ->where('semester', $semester);
                    })
                    ->with(['standar_lulusan_sub_kompetensi' => function ($sub) use ($jenjang, $semester) {
                        $sub->where('jenjang', $jenjang)
                            ->where('semester', $semester);
                    }]);
                }
            ])
            ->whereHas('standar_lulusan_kompetensi.standar_lulusan_sub_kompetensi', function ($sub) use ($jenjang, $semester) {
                $sub->where('jenjang', $jenjang)
                    ->where('semester', $semester);
            })
            ->get();

        // SORTING KOMPETENSI
        foreach ($data as $kategori) {
            $kategori->standar_lulusan_kompetensi =
                $kategori->standar_lulusan_kompetensi
                    ->sortBy(function ($item) {

                        // contoh: "7.13" → [7,13]
                        $parts = explode('.', $item->id);

                        $first = intval($parts[0] ?? 0);
                        $second = intval($parts[1] ?? 0);

                        return [$first, $second];
                    })
                    ->values();
        }

        return view('walikelas.skl.index', compact('data', 'title'));
    }


    public function aqidah()
    {
        return $this->loadKategori(1, 'Aqidah yang Lurus');
    }

    public function ibadah()
    {
        return $this->loadKategori(2, 'Melakukan Ibadah yang Benar');
    }
    public function kepribadian()
    {
        return $this->loadKategori(3, 'Berkepribadian Matang dan Berakhlak Mulia');
    }
    public function kedisiplinan()
    {
        return $this->loadKategori(4, 'Menjadi Pribadiyang Bersungguh-sungguh, Disiplin dan Mampu Mengendalikan Diri');
    }
    public function alquran()
    {
        return $this->loadKategori(5, 'Memiliki Kemampuan Membaca, Menghafal dan Memahami Al Quran dengan Baik');
    }
    public function wawasan()
    {
        return $this->loadKategori(6, 'Memiliki Wawasan yang Luas');
    }
    public function lifeskill()
    {
        return $this->loadKategori(7, 'Memiliki Keterampilan Hidup (life skill)');
    }

    private function loadKategori($kategori_id, $title)
    {
        if (!Auth::user()->hasRole('wali')) {
            return abort(403);
        }

        $tapel = Tapel::latest()->first();
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        $kelas = Kelas::where('guru_id', $guru->id)->latest()->first();

        $jenjang = $kelas->tingkatan_kelas;
        $semester = $tapel->semester;

        $data_rencana_penilaian = RencanaStandarLulusan::with([
            'standar_lulusan_kompetensi.standar_lulusan_kategori',
            'standar_lulusan_kompetensi.standar_lulusan_sub_kompetensi' => function ($q) use ($jenjang, $semester) {
                $q->where('jenjang', $jenjang)->where('semester', $semester);
            }
        ])
        ->whereHas('standar_lulusan_kompetensi.standar_lulusan_sub_kompetensi', function ($q) use ($jenjang, $semester) {
            $q->where('jenjang', $jenjang)->where('semester', $semester);
        })
        ->get();

        $data_anggota_kelas = AnggotaKelas::where('kelas_id', $kelas->id)
            ->with('siswa')
            ->get();

        $data_all = StandarLulusanKategori::where('id', $kategori_id)
            ->with([
                'standar_lulusan_kompetensi' => function ($q) use ($jenjang, $semester) {
                    $q->whereHas('standar_lulusan_sub_kompetensi', function ($sub) use ($jenjang, $semester) {
                        $sub->where('jenjang', $jenjang)
                            ->where('semester', $semester);
                    })
                    ->with([
                        'standar_lulusan_sub_kompetensi' => function ($sub) use ($jenjang, $semester) {
                            $sub->where('jenjang', $jenjang)
                                ->where('semester', $semester);
                        },
                        // ambil nilai tanpa filter siswa
                        'nilai_standar_lulusan',
                    ]);
                }
            ])
            ->whereHas('standar_lulusan_kompetensi.standar_lulusan_sub_kompetensi', function ($sub) use ($jenjang, $semester) {
                $sub->where('jenjang', $jenjang)
                    ->where('semester', $semester);
            })
            ->get();


        // --- SORTING KODE UTAMA (7.1, 7.2, dst) ---
        foreach ($data_all as $kategori) {
            $kategori->standar_lulusan_kompetensi =
                $kategori->standar_lulusan_kompetensi
                    ->sortBy(function ($item) {
                        // id bentuk string: "7.1", "7.13", "2.6"
                        $parts = explode('.', $item->id);

                        return [
                            intval($parts[0] ?? 0), // angka depan
                            intval($parts[1] ?? 0), // angka belakang
                        ];
                    })
                    ->values();
        }


        // --- CEK APAKAH SUDAH ADA NILAI ---
        $kompetensi_ids = $data_all
            ->pluck('standar_lulusan_kompetensi')
            ->flatten()
            ->pluck('id');

        $ada_nilai = NilaiStandarLulusan::whereIn(
                'standar_lulusan_kompetensi_id',
                $kompetensi_ids
            )->exists();


        // --- VIEW EDIT ATAU CREATE ---
        $view_name = $ada_nilai
            ? 'walikelas.skl.penilaian.edit'
            : 'walikelas.skl.penilaian.create';

        return view($view_name, compact(
            'data_anggota_kelas',
            'title',
            'data_all',
            'data_rencana_penilaian',
            'kelas'
        ));

    }
}
