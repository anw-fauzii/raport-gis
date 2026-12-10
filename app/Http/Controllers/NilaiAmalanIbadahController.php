<?php

namespace App\Http\Controllers;

use App\Models\AnggotaT2Q;
use App\Models\Guru;
use App\Models\NilaiAmalanIbadah;
use App\Models\Tapel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiAmalanIbadahController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','revalidate']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::user()->hasRole('t2q')){
            $title = 'Nilai Sholat';
            $tapel = Tapel::latest()->first();     
            $guru = Guru::where('user_id', Auth::user()->id)->first();
            $data_rencana_penilaian = AnggotaT2Q::where('guru_id', $guru->id)->where('tapel_id', $tapel->id)->groupBy('tingkat')->get();
            $cek_nilai = NilaiAmalanIbadah::join('anggota_t2q','nilai_amalan_ibadah.anggota_kelas_id','=','anggota_t2q.anggota_kelas_id')
            ->where('guru_id', $guru->id)->where('tapel_id', $tapel->id)->get();
            return view('t2q.penilaian-amalan-ibadah.index', compact('title', 'data_rencana_penilaian','guru','cek_nilai'));
        }else{
            return response()->view('errors.403', [abort(403), 403]);
        }
    }

    public function edit($id)
    {
        if(Auth::user()->hasRole('t2q')){
            $guru = Guru::where('user_id', Auth::user()->id)->first();
            $tapel = Tapel::latest()->first();
            $data_anggota_kelas = AnggotaT2Q::where('guru_id', $guru->id)->where('tingkat',$id)->where('tapel_id', $tapel->id)->get();
            $cek_nilai = NilaiAmalanIbadah::join('anggota_t2q','nilai_amalan_ibadah.anggota_kelas_id','=','anggota_t2q.anggota_kelas_id')
            ->where('guru_id', $guru->id)->where('anggota_t2q.tingkat',$id)->where('tapel_id', $tapel->id)->get();
            $count_kd_nilai = count($cek_nilai);

            if ($count_kd_nilai == 0) {
                $title = 'Input Nilai Amalan Ibadah';
                return view('t2q.penilaian-amalan-ibadah.create', compact('title', 'data_anggota_kelas'));
            } else {
                foreach ($data_anggota_kelas as $anggota_kelas) {
                    $data_nilai = NilaiAmalanIbadah::where('anggota_kelas_id', $anggota_kelas->anggota_kelas_id)->get();
                    $anggota_kelas->data_nilai = $data_nilai;
                }
                $title = 'Edit Nilai Amalan Ibadah';
                return view('t2q.penilaian-amalan-ibadah.edit', compact('title', 'data_anggota_kelas'));
            }
        }else{
            return response()->view('errors.403', [abort(403), 403]);
        }
    }

    public function store(Request $request)
    {
        $tapel = Tapel::latest()->first();
        if(Auth::user()->hasRole('t2q')){
            for ($cound_siswa = 1; $cound_siswa <= $request->jumlah; $cound_siswa++) {
                if($request->nilai_sholat[$cound_siswa] === "1"){
                    $deskripsi_nilai_sholat = "Ananda mulai berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, perlu dimotivasi agar salat menjadi pembiasaan ibadah wajib yang harus dilaksanakan seorang muslim.";
                }else if($request->nilai_sholat[$cound_siswa] === "2"){
                    $deskripsi_nilai_sholat = "Ananda sedang berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, perlu dimotivasi agar istiqomah dalam menjaga salatnya.";
                }else if($request->nilai_sholat[$cound_siswa] === "3"){
                    $deskripsi_nilai_sholat = "Ananda berkembang sesuai harapan dalam menjadikan salat 5 waktu sebagai kebiasaan, semoga selalu istiqomah dalam beribadah.";
                }else if($request->nilai_sholat[$cound_siswa] === "4"){
                    $deskripsi_nilai_sholat = "Ananda sangat berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, semoga selalu istiqomah dalam beribadah dan menjadi contoh yang baik untuk lingkungan sekitarnya.";
                }
                
                if($request->nilai_tilawah[$cound_siswa] === "1"){
                    $deskripsi_nilai_tilawah = "Ananda mulai berkembang dalam menjadikan tilawah sebagai kebiasaan, perlu dimotivasi agar salat menjadi pembiasaan ibadah yang harus dilaksanakan sebagai seorang muslim.";
                }else if($request->nilai_tilawah[$cound_siswa] === "2"){
                    $deskripsi_nilai_tilawah = "Ananda sedang berkembang dalam menjadikan tilawah sebagai kebiasaan, perlu dimotivasi agar istiqomah dalam menjaga tilawahnya.";
                }else if($request->nilai_tilawah[$cound_siswa] === "3"){
                    $deskripsi_nilai_tilawah = "Ananda berkembang sesuai harapan dalam menjadikan tilawah sebagai kebiasaan, semoga selalu istiqomah dalam beribadah.";
                }else if($request->nilai_tilawah[$cound_siswa] === "4"){
                    $deskripsi_nilai_tilawah = "Ananda sangat berkembang dalam menjadikan tilawah sebagai kebiasaan, semoga selalu istiqomah dalam beribadah dan menjadi contoh yang baik untuk lingkungan sekitarnya.";
                }
                $data_nilai = array(
                    'anggota_kelas_id'  => $request->anggota_kelas_id[$cound_siswa],
                    'nilai_sholat'  => $request->nilai_sholat[$cound_siswa],
                    'nilai_tilawah'  => $request->nilai_tilawah[$cound_siswa],
                    'deskripsi_tilawah' => $deskripsi_nilai_tilawah,
                    'deskripsi_sholat' => $deskripsi_nilai_sholat,
                    'created_at'  => Carbon::now(),
                    'updated_at'  => Carbon::now(),
                );
                NilaiAmalanIbadah::insert($data_nilai);  
            }
            return redirect('penilaian-amalan-ibadah')->with('success', 'Data nilai amalan ibadah berhasil disimpan.');
        }else{
            return response()->view('errors.403', [abort(403), 403]);
        }
    }

    public function update(Request $request, $id)
    {
        if(Auth::user()->hasRole('t2q')){
            for ($cound_siswa = 1; $cound_siswa <= $request->jumlah; $cound_siswa++) {
                $nilai = NilaiAmalanIbadah::where('anggota_kelas_id', $request->anggota_kelas_id[$cound_siswa])->first();
                if($request->nilai_sholat[$cound_siswa] === "1"){
                    $deskripsi_nilai_sholat = "Ananda mulai berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, perlu dimotivasi agar salat menjadi pembiasaan ibadah wajib yang harus dilaksanakan seorang muslim.";
                }else if($request->nilai_sholat[$cound_siswa] === "2"){
                    $deskripsi_nilai_sholat = "Ananda sedang berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, perlu dimotivasi agar istiqomah dalam menjaga salatnya.";
                }else if($request->nilai_sholat[$cound_siswa] === "3"){
                    $deskripsi_nilai_sholat = "Ananda berkembang sesuai harapan dalam menjadikan salat 5 waktu sebagai kebiasaan, semoga selalu istiqomah dalam beribadah.";
                }else if($request->nilai_sholat[$cound_siswa] === "4"){
                    $deskripsi_nilai_sholat = "Ananda sangat berkembang dalam menjadikan salat 5 waktu sebagai kebiasaan, semoga selalu istiqomah dalam beribadah dan menjadi contoh yang baik untuk lingkungan sekitarnya.";
                }
                
                if($request->nilai_tilawah[$cound_siswa] === "1"){
                    $deskripsi_nilai_tilawah = "Ananda mulai berkembang dalam menjadikan tilawah sebagai kebiasaan, perlu dimotivasi agar salat menjadi pembiasaan ibadah yang harus dilaksanakan sebagai seorang muslim.";
                }else if($request->nilai_tilawah[$cound_siswa] === "2"){
                    $deskripsi_nilai_tilawah = "Ananda sedang berkembang dalam menjadikan tilawah sebagai kebiasaan, perlu dimotivasi agar istiqomah dalam menjaga tilawahnya.";
                }else if($request->nilai_tilawah[$cound_siswa] === "3"){
                    $deskripsi_nilai_tilawah = "Ananda berkembang sesuai harapan dalam menjadikan tilawah sebagai kebiasaan, semoga selalu istiqomah dalam beribadah.";
                }else if($request->nilai_tilawah[$cound_siswa] === "4"){
                    $deskripsi_nilai_tilawah = "Ananda sangat berkembang dalam menjadikan tilawah sebagai kebiasaan, semoga selalu istiqomah dalam beribadah dan menjadi contoh yang baik untuk lingkungan sekitarnya.";
                }
                $data_nilai = array(
                    'anggota_kelas_id'  => $request->anggota_kelas_id[$cound_siswa],
                    'nilai_sholat'  => $request->nilai_sholat[$cound_siswa],
                    'nilai_tilawah'  => $request->nilai_tilawah[$cound_siswa],
                    'deskripsi_tilawah' => $deskripsi_nilai_tilawah,
                    'deskripsi_sholat' => $deskripsi_nilai_sholat,
                    'created_at'  => Carbon::now(),
                    'updated_at'  => Carbon::now(),
                );
                $nilai->update($data_nilai);  
            }
            return redirect('penilaian-amalan-ibadah')->with('success', 'Data nilai amalan ibadah berhasil diupdate.');
        }else{
            return response()->view('errors.403', [abort(403), 403]);
        }
    }
}
