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

<!-- ./row -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list-ol"></i> {{$title}}</h3>
          <div class="card-tools">
            <span class="badge light badge-success">Data Sudah Tersimpan Sebelumnya</span>
          </div>
      </div>

      <div class="card-body">

        <form action="{{ route('penilaian-skl.update', $kelas->id) }}" method="POST">
          {{ method_field('PATCH') }}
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

                  @php $indexKompetensi = 0; @endphp

@foreach($data_all as $kategori)
    @foreach($kategori->standar_lulusan_kompetensi as $kompetensi)

        @php
            // Nilai khusus untuk siswa ini
            $nilaiDB = $kompetensi->nilai_standar_lulusan
                ->where('anggota_kelas_id', $anggota_kelas->id)
                ->first()
                ->nilai ?? null;
        @endphp

        <td class="text-center" style="width: 200px;">
            <select class="form-control"
                    name="nilai[{{ $indexKompetensi }}][]"
                    style="width: 100%;"
                    required>

                <option value="4" {{ $nilaiDB == 4 ? 'selected' : '' }}>SAB</option>
                <option value="3" {{ $nilaiDB == 3 ? 'selected' : '' }}>BSH</option>
                <option value="2" {{ $nilaiDB == 2 ? 'selected' : '' }}>MB</option>
                <option value="1" {{ $nilaiDB == 1 ? 'selected' : '' }}>BB</option>

            </select>
        </td>

        @php $indexKompetensi++; @endphp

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
        <a href="{{ route('penilaian-modest.index') }}" class="btn btn-default float-right mr-2">Batal</a>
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
  $(document).ready(function() {
    $("body").tooltip({ selector: '[data-toggle=tooltip]' });
  });
  function submitForm(btn) {
    btn.disabled = true;  
    btn.form.submit();
  }
</script>
@stop