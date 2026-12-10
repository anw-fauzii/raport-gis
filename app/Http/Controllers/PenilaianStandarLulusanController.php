<?php

namespace App\Http\Controllers;

use App\Models\StandarLulusan\NilaiStandarLulusan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianStandarLulusanController extends Controller
{
    public function store(Request $request)
    {
        if(Auth::user()->hasRole('wali')){
            if (is_null($request->anggota_kelas_id)) {
                return back()->with('error', 'Data siswa tidak ditemukan');
            } else {
                for ($cound_siswa = 0; $cound_siswa < count($request->anggota_kelas_id); $cound_siswa++) {
                    for ($count_penilaian = 0; $count_penilaian < count($request->standar_lulusan_kompetensi_id); $count_penilaian++) {
                        $data_nilai = array(
                            'anggota_kelas_id'  => $request->anggota_kelas_id[$cound_siswa],
                            'standar_lulusan_kompetensi_id' => $request->standar_lulusan_kompetensi_id[$count_penilaian],
                            'nilai'  => ltrim($request->nilai[$count_penilaian][$cound_siswa]),
                            'created_at'  => Carbon::now(),
                            'updated_at'  => Carbon::now(),
                        );
                        $data_penilaian_siswa[] = $data_nilai;
                    }
                    $store_data_penilaian = $data_penilaian_siswa;
                }
                NilaiStandarLulusan::insert($store_data_penilaian);
                return redirect()->back()->with('success', 'Data Nilai modest berhasil disimpan.');
            }
        }else{
            return response()->view('errors.403', [abort(403), 403]);
        }
    }
    public function update(Request $request)
{
    if (!Auth::user()->hasRole('wali')) {
        return response()->view('errors.403', [abort(403), 403]);
    }

    // Validasi minimal
    if (is_null($request->anggota_kelas_id)) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    $kompetensi_ids = $request->standar_lulusan_kompetensi_id;    // list kompetensi
    $siswa_ids      = $request->anggota_kelas_id;                 // list siswa
    $nilai_matrix   = $request->nilai;                            // nilai[k][s]

    $data_penilaian = [];

    foreach ($kompetensi_ids as $k_index => $kompetensi_id) {

        foreach ($siswa_ids as $s_index => $siswa_id) {

            // Ambil nilai dari matrix
            $nilai = $nilai_matrix[$k_index][$s_index] ?? null;

            if ($nilai === null) continue;

            // UPDATE atau CREATE
            NilaiStandarLulusan::updateOrCreate(
                [
                    'standar_lulusan_kompetensi_id' => $kompetensi_id,
                    'anggota_kelas_id'              => $siswa_id,
                ],
                [
                    'nilai'      => $nilai,
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }

    return redirect()->back()->with('success', 'Data nilai berhasil diperbarui.');
}

}
