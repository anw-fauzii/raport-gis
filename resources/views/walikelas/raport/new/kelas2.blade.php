<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <title>{{$title}} | {{$anggota_kelas->siswa->nama_lengkap}} ({{$anggota_kelas->siswa->nis}})</title>
  <link href="./assets/invoice_raport.css" rel="stylesheet">
</head>
<style>
body {
    margin-top: 8mm; 
  }
  table { page-break-inside:auto }
  tr    { page-break-inside:avoid}
  thead { display:table-header-group }
</style>
<body>
  <!-- Page 5 Penilaian Peserta Didik -->
  <div class="invoice-box">
    <div class="header">
      <table>
        <tr>
          <td style="width: 23%;">Nama Peserta Didik</td>
          <td style="width: 40%;">: {{$anggota_kelas->siswa->nama_lengkap}} </td>
          <td style="width: 20%;">Kelas</td>
          <td style="width: 13%;">: {{$anggota_kelas->kelas->romawi}}</td> 
        </tr>
        <tr style="line-height: 20px;">
          <td style="width: 23%;">Nomor Induk/NISN</td>
          <td style="width: 52%;">: {{$anggota_kelas->siswa->nis}}/{{$anggota_kelas->siswa->nisn}} </td>
          <td style="width: 20%;">Semester</td>
          <td style="width: 13%;">:
            @if($anggota_kelas->kelas->tapel->semester == 1)
            Ganjil
            @else
            Genap
            @endif
          </td>
        </tr>
        <tr style="line-height: 20px;">
          <td style="width: 23%;">Nama Sekolah</td>
          <td style="width: 40%;">: {{$sekolah->nama_sekolah}}</td>
          <td style="width: 20%;">Tahun Ajaran</td>
          <td style="width: 13%;">: {{$anggota_kelas->kelas->tapel->tahun_pelajaran}}</td>
        </tr>
        <tr style="line-height: 20px;">
          <td style="width: 23%;">Alamat</td>
          <td colspan="4" style="width: 52%;">: Jl. Ciledug No 283 - Garut</td>
        </tr>
      </table>
    </div>
    <div class="content">
      <h3 style="line-height: 1.6;">
          <strong>LAPORAN NILAI HASIL BELAJAR</strong>
      </h3>
      <table cellspacing="0">
        <tr>
          <td colspan="4" style="height: 30px;"><strong>C. STANDAR KOMPETENSI LULUSAN</strong></td>
        </tr>
        <thead>
          <tr class="heading">
            <td style="width: 6%;" rowspan="2">NO</td>
            <td style="width: 66%;" rowspan="2">KOMPETENSI</td>
            <td style="width: 28%;" colspan="4">CAPAIAN</td>
          </tr>
          <tr class="heading">
            <td style="width: 7%;">SAB</td>
            <td style="width: 7%;">BSH</td>
            <td style="width: 7%;">MB</td>
            <td style="width: 7%;">BB</td>
          </tr>
        </thead>
        @foreach($data_all as $kategori)
        <tr class="sikap">
          <td style="text-align:center;"><strong>{{$kategori->id}}</strong></td>
          <td colspan="5">
            <strong>{!!$kategori->judul!!}</strong>
          </td>
        </tr>
            @foreach($kategori->standar_lulusan_kompetensi as $kompetensi)
            <tr class="sikap">
              <td style="text-align:center;">{{ $kompetensi->id }}</td>
                  <td class="description" style="line-height: 1.4;">
                    {{ $kompetensi->kompetensi }}
                    <ul style="margin-top: 2px; margin-bottom: 2px; padding-left: 16px;">
                      @foreach ($kompetensi->standar_lulusan_sub_kompetensi as $item)
                          <li style="line-height: 1.4;">{{$item->sub_kompetensi}}</li>
                      @endforeach
                    </ul>
                  </td>
                    @php
                        $nilai = $kompetensi->nilai_standar_lulusan->first()->nilai ?? '-';
                    @endphp
                  <td style="text-align:center">@if($nilai == 4)<img src="assets/images/logo/checklist.png" alt="Logo" width="45%">@endif</td>
            <td style="text-align:center">@if($nilai == 3)<img src="assets/images/logo/checklist.png" alt="Logo" width="45%">@endif</td>
            <td style="text-align:center">@if($nilai == 2)<img src="assets/images/logo/checklist.png" alt="Logo" width="45%">@endif</td>
            <td style="text-align:center">@if($nilai == 1)<img src="assets/images/logo/checklist.png" alt="Logo" width="45%">@endif</td>
            </tr>
            @endforeach

        @endforeach
      </table><br>
      <table cellspacing="0">
        <tr>
          <td style="height: 30px;"><strong>E. CATATAN WALI KELAS</strong></td>
        </tr>
        <tr class="sikap">
          <td class="description">
            @if($catatan_umum)
            <span>{{$catatan_umum->catatan}}</span>
            @else
            -
            @endif
          </td>
        </tr>
      </table><br>
      <table cellspacing="0" width="100%">
        <tr>
          <td width="50%">
            <table cellspacing="0">
              <tr>
                <td style="height: 30px;"><strong>F. KETIDAKHADIRAN</strong></td>
              </tr>
              @if($kehadiran)
              <tr class="sikap">
                <td width="25%">Sakit</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">{{$kehadiran->sakit}} Hari</td>
              </tr>
              <tr class="sikap">
                <td width="25%">Izin</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">{{$kehadiran->izin}} Hari</td>
              </tr>
              <tr class="sikap">
                <td width="25%">Tanpa Keterangan</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">{{$kehadiran->tanpa_keterangan}} Hari</td>
              </tr>
              @else
              <tr class="sikap">
                <td width="25%">Sakit</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">-</td>
              </tr>
              <tr class="sikap">
                <td width="25%">Izin</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">-</td>
              </tr>
              <tr class="sikap">
                <td width="25%">Tanpa Keterangan</td>
                <td class="text-center" width="2%">:</td>
                <td width="13%">-</td>
              </tr>
              @endif
            </table>
          </td>
          <td width="5%"></td>
          <td width="45%">
            {{-- nanti isi keterangan yaa! --}}
          </td>
        </tr>
      </table>
      <div style="padding-top:1rem; font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;">
      <table>
        <tr style="text-align:center">
          <td style="width: 45%;">
            Mengetahui <br>
            Orang Tua/Wali, <br><br><br><br><br>
            .............................
          </td>
          <td style="width: 10%;">
          <td style="width: 45%;">
          {{$anggota_kelas->kelas->tapel->tgl_raport->tempat_penerbitan}}, {{$anggota_kelas->kelas->tapel->tgl_raport->tanggal_pembagian->isoFormat('D MMMM Y')}}<br>
            Wali Kelas, <br><br><br><br><br>
            <span style="text-transform: capitalize;"><b><u>{{$guru->nama_lengkap}}, {{$guru->gelar}}</u></b></span><br>
            @if($guru->nuptk)
            NUPTK. {{$guru->nuptk}}
            @else
            NIPY. {{$guru->nip}}
            @endif
          </td>
        </tr>
        <tr style="text-align:center">
          <td colspan="3" style="width: 100%;">
            Mengetahui <br>
            Kepala Sekolah, <br><br><br><br><br>
            <b><u>Puji Fauziah, S.Pd.SD.</u></b><br>
            NRKS. {{$sekolah->nip_kepala_sekolah}}
          </td>
        </tr>
      </table>
      </div>
    </div>
  </div>
  <script type="text/php">
      if ( isset($pdf) ) {
          $x = 520;
          $y = 800;
          $text = "{PAGE_NUM} of {PAGE_COUNT}";
          $font = $fontMetrics->get_font("helvetica", "bold");
          $size = 10;
          $color = array(0,0,0);
          $word_space = 0.0;
          $char_space = 0.0;
          $angle = 0.0;
          $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
      }
  </script>
</body>
</html>