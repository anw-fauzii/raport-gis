@extends('adminlte::page')

@section('title', 'Nilai Modest')

@section('content_header')
    
<div class="container-fluid">
  <div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0 text-dark">{{$title}}</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item "><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">{{$title}}</li>
      </ol>
    </div><!-- /.col -->
  </div><!-- /.row -->
</div><!-- /.container-fluid -->

@stop

@section('content')
<style>
  /* container tetap bisa scroll horizontal */
  .table-responsive {
    overflow-x: auto;
  }

  /* sticky header (tetap terlihat saat scroll vertikal) */
  .table thead th {
    position: sticky;
    top: 0;
    z-index: 6;
  }

  /* sticky untuk kolom pertama (No) */
  .sticky-col-first {
    position: sticky;
    left: 0;
    z-index: 7; /* lebih tinggi supaya di atas sel lainnya */
    background: #f8f9fa; /* sesuaikan, biasanya warna latar tabel */
  }

  /* sticky untuk kolom kedua (Nama Siswa) */
  .sticky-col-second {
    position: sticky;
    left: 60px; /* harus sama dengan lebar kolom pertama */
    z-index: 6;
    background: #ffffff;
  }

  /* kalau header juga sticky, beri z-index lebih tinggi */
  .table thead .sticky-col-first,
  .table thead .sticky-col-second {
    z-index: 9;
    background: #007bff; /* sesuai bg-primary */
    color: #fff;
  }

  /* kecilkan padding untuk kolom nilai agar muat */
  .small-cell {
    width: 60px;
    max-width: 60px;
    padding: 4px;
  }

  /* pastikan sel sticky memiliki border kanan supaya jelas */
  .sticky-col-first, .sticky-col-second {
    border-right: 1px solid #dee2e6;
  }

  /* Untuk memastikan tampilan pada mobile tetap rapi */
  @media (max-width: 575px) {
    .sticky-col-second { left: 54px; } /* jika No kolom menyusut */
  }
</style>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list-ol"></i> {{$title}}</h3>
      </div>

      <div class="card-body">

        <form action="{{ route('penilaian-skl.store') }}" method="POST">
          @csrf

          <div class="table-responsive"  style="overflow-x: auto; white-space: nowrap;">
            <table class="table table-bordered table-hover table-striped">
              <thead class="bg-primary">
                @php
                    $totalKompetensi = $data_all->sum(function ($kategori) {
                        return $kategori->standar_lulusan_kompetensi->count();
                    });
                @endphp
                <tr>
                  <tr>
                    <th rowspan="2" class="text-center sticky-col-first" style="vertical-align: middle; width: 60px;">No</th>
                    <th rowspan="2" class="text-center sticky-col-second" style="vertical-align: middle; width: 180px;">Nama Siswa</th>
                    <th colspan="{{ $totalKompetensi }}" class="text-center">Kompetensi Dasar</th>
                  </tr>
                </tr>
                <tr>
                  @foreach($data_all as $kategori)
                    @foreach($kategori->standar_lulusan_kompetensi as $rencana_penilaian)
                        <input type="hidden" name="standar_lulusan_kompetensi_id[]" value="{{ $rencana_penilaian->id }}">
                        <td class="text-center" style="width: 200px;">
                            <a href="#" type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="{{ $rencana_penilaian->kompetensi }}">
                                <b>----{{ $rencana_penilaian->id }}----</b>
                            </a>
                        </td>
                    @endforeach
                @endforeach
                </tr>
              </thead>
              <tbody>
                <?php $no = 0; ?>
                @foreach($data_anggota_kelas->sortBy('anggota_kelas.id') as $anggota_kelas)
                <?php $no++; ?>
                <tr>
                  <td class="text-center sticky-col-first">{{$no}}</td>
                  <td class="sticky-col-second">{{$anggota_kelas->siswa->nama_lengkap}}</td>
                  <input type="hidden" name="anggota_kelas_id[]" value="{{$anggota_kelas->id}}">

                  <?php $i = -1; ?>
                  @foreach($data_all as $kategori)
                    @foreach($kategori->standar_lulusan_kompetensi as $kompetensi)
                    <?php $i++; ?>
                        <td class="text-center" style="width: 200px;">
                            <select class="form-control"
                                    name="nilai[{{$i}}][]"
                                    style="width: 100%;" required >
                                <option value="4">SAB</option>
                                <option value="3" selected>BSH</option>
                                <option value="2">MB</option>
                                <option value="1">BB</option>
                            </select>
                        </td>
                    @endforeach
                  @endforeach


                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <p id="demo"></p>
      </div>

      <div class="card-footer clearfix">
        <button type="submit" onclick="submitForm(this);" class="btn btn-primary float-right">Simpan</button>
      </div>
      </form>
    </div>
    <!-- /.card -->
  </div>

</div>
<!-- /.row -->
@stop

@section('css')
<link rel="stylesheet" href="{{asset('vendor/datatables/css/dataTables.bootstrap4.css')}}">
@stop

@section('js')
<script src="{{asset('vendor/datatables/js/jquery.dataTables.js')}}"></script>
<script src="{{asset('vendor/datatables/js/dataTables.bootstrap4.js')}}"></script>

<script>
  $(function () {
    $("#example1").DataTable();
  });
  function submitForm(btn) {
    btn.disabled = true;  
    btn.form.submit();
  }
</script>
@stop