@extends('adminlte::page')

@section('title', 'Nilai Tahsin dan Tahfidz')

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

        <form action="{{ route('penilaian-tahsin.update', Auth::user()->id) }}" method="POST">
          {{ method_field('PATCH') }}
          @csrf
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead class="bg-primary">
                <tr>
                  <th rowspan="2" style="vertical-align: middle;" class="text-center" style="width: 100px;">No</th>
                  <th rowspan="2" style="vertical-align: middle;" class="text-center">Nama Siswa</th>
                  <th rowspan="2" style="vertical-align: middle;" class="text-center">Kelas</th>
                  <th colspan="5" class="text-center">Tahsin</th>
                </tr>
                <tr class="text-center">
                  <td><a href="#" type="button"  class="btn btn-sm btn-primary" data-toggle="tooltip" title="Jilid/Surah"><b>Jilid</b></a></td>
                  <td><a href="#" type="button"  class="btn btn-sm btn-primary" data-toggle="tooltip" title="Halaman/Ayat"><b>Halaman/Surah</b></a></td>
                  <td><a href="#" type="button"  class="btn btn-sm btn-primary" data-toggle="tooltip" title="Nilai"><b>Nilai</b></a></td>
                  <td><a href="#" type="button"  class="btn btn-sm btn-primary" data-toggle="tooltip" title="Kekurangan"><b>Kekurangan</b></a></td>
                  <td><a href="#" type="button"  class="btn btn-sm btn-primary" data-toggle="tooltip" title="Kelebihan"><b>Kelebihan</b></a></td>
                </tr>
              </thead>
              <tbody>
                <?php $i = 0; ?>
                @foreach($data_anggota_kelas->sortBy('siswa.nama_lengkap') as $anggota_kelas)
                <?php $i++; ?>
                @foreach($anggota_kelas->data_nilai as $nilai)
                
                <tr>
                  <td class="text-center">{{$i}}</td>
                  <td>{{$anggota_kelas->anggota_kelas->siswa->nama_lengkap}}</td>           
                  <td class="text-center">{{$anggota_kelas->anggota_kelas->siswa->kelas->nama_kelas}}</td>
                  <td>
                    <input type="hidden" name="anggota_kelas_id[{{$i}}]" value="{{$anggota_kelas->anggota_kelas_id}}">
                    <select id="category{{$i}}" data-category="{{$i}}" class="form-control select2 category-jilid" name="tahsin_jilid[{{$i}}]" style="width: 100%;" required>
                      <option value="">-- Jilid --</option>
                      <option value="Jilid 1" @if($nilai->tahsin_jilid=="Jilid 1") selected @endif>Jilid 1</option>
                      <option value="Jilid 2" @if($nilai->tahsin_jilid=="Jilid 2") selected @endif>Jilid 2</option>
                      <option value="Jilid 3" @if($nilai->tahsin_jilid=="Jilid 3") selected @endif>Jilid 3</option>
                      <option value="Jilid 4" @if($nilai->tahsin_jilid=="Jilid 4") selected @endif>Jilid 4</option>
                      <option value="Talaqqi Juz 1-5" @if($nilai->tahsin_jilid=="Talaqqi Juz 1-5") selected @endif>Talaqqi Juz 1-5</option>
                      <option value="Talaqqi Juz 30" @if($nilai->tahsin_jilid=="Talaqqi Juz 30") selected @endif>Talaqqi Juz 30</option>
                      <option value="Ghorib 1" @if($nilai->tahsin_jilid=="Ghorib 1") selected @endif>Ghorib 1</option>
                      <option value="Ghorib 2" @if($nilai->tahsin_jilid=="Ghorib 2") selected @endif>Ghorib 2</option>
                      <option value="Tajwid 1" @if($nilai->tahsin_jilid=="Tajwid 1") selected @endif>Tajwid 1</option>
                      <option value="Tajwid 2" @if($nilai->tahsin_jilid=="Tajwid 2") selected @endif>Tajwid 2</option>
                      <option value="Tilawah" @if($nilai->tahsin_jilid=="Tilawah") selected @endif>Tilawah</option>
                    </select>
                  </td>
                  <td>
                    <input type="text" class="form-control" name="tahsin_halaman[{{$i}}]" value="{{$nilai->tahsin_halaman}}" min="0" max="100" required>
                  </td>
                  <td>
                    <input type="number" class="form-control" name="tahsin_nilai[{{$i}}]" value="{{$nilai->tahsin_nilai}}" min="0" max="100" required oninvalid="this.setCustomValidity('Nilai harus berisi antara 0 s/d 100')" oninput="setCustomValidity('')">
                  </td>
                  <td>
                    {{-- Konversi string "dan" menjadi array bersih langsung di Blade --}}
                    @php
                        $kekurangan_array = $nilai ? array_map('trim', explode(',', str_replace(' serta ', ', ', $nilai->tahsin_kekurangan))) : [];
                    @endphp
                    
                    <select class="form-control select2" multiple="multiple" name="tahsin_kekurangan[{{$i}}][]" style="width: 100%;" required>
                        <option value="" disabled>-- Perbaikan --</option>
                        @foreach($komentar as $data)
                        <option value="{{$data->komentar}}" {{ in_array($data->komentar, $kekurangan_array) ? 'selected' : '' }}>{{$data->komentar}}</option>
                        @endforeach
                    </select>
                    </td>

                    <td>
                    {{-- Konversi string "dan" menjadi array bersih langsung di Blade --}}
                    @php
                        $kelebihan_array = $nilai ? array_map('trim', explode(',', str_replace(' serta ', ', ', $nilai->tahsin_kelebihan))) : [];
                    @endphp

                    <select class="form-control select2" multiple="multiple" name="tahsin_kelebihan[{{$i}}][]" style="width: 100%;" required>
                        <option value="" disabled>-- Sudah Bagus --</option>
                        @foreach($komentar as $data)
                        <option value="{{$data->komentar}}" {{ in_array($data->komentar, $kelebihan_array) ? 'selected' : '' }}>{{$data->komentar}}</option>
                        @endforeach
                    </select>
                    </td>
                </tr>
                @endforeach
                @endforeach
                <input type="hidden" name="jumlah" value="{{count($data_anggota_kelas)}}">
              </tbody>
            </table>
          </div>
      </div>

      <div class="card-footer clearfix">
        <button type="submit" onclick="submitForm(this);" class="btn btn-primary float-right">Simpan</button>
        <a href="{{ route('penilaian-sholat.index') }}" class="btn btn-default float-right mr-2">Batal</a>
      </div>
      </form>
    </div>
    <!-- /.card -->
  </div>

</div>
<!-- /.row -->

@stop

@section('css')
<link rel="stylesheet" href="{{asset('vendor/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('vendor/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('vendor/datatables/css/dataTables.bootstrap4.css')}}">
@stop

@section('js')
<script src="{{asset('vendor/select2/js/select2.full.min.js')}}"></script>
<script src="{{asset('vendor/datatables/js/jquery.dataTables.js')}}"></script>
<script src="{{asset('vendor/datatables/js/dataTables.bootstrap4.js')}}"></script>

<script>
  $(function () {
    $("#example1").DataTable();
    $('.select2').select2({
      theme : 'bootstrap4',
    })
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