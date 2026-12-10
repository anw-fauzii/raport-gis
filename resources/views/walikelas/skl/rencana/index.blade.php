@extends('adminlte::page')

@section('title', 'Rencana Proactive')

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
<div class="row">
    <div class="col-12">
        <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-check"></i> {{$title}}</h3>
            <div class="card-tools">
            <button type="button" class="btn btn-tool btn-sm" data-toggle="modal" data-target="#modal-tambah">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
            <form action="#" method="POST">
    @csrf

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Siswa</th>
                @foreach ($data_all as $komp)
                    <th>{{ $komp->kompetensi }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach ($data_anggota_kelas as $anggota)
                <tr>
                    <td>{{ $anggota->siswa->nama }}</td>

                    @foreach ($data_all as $komp)
                        <td>
                            <input type="number"
                                   name="nilai[{{ $anggota->id }}][{{ $komp->id }}]"
                                   class="form-control"
                                   min="0" max="100">
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="submit" class="btn btn-primary">Simpan Semua Nilai</button>
</form>

        </div>
        <!-- /.card -->
    </div>
</div>
@include('walikelas.skl.rencana.create')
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
  function toggleSelectAll() {
    var checkboxes = document.getElementsByName('standar_lulusan_kompetensi_id[]');
    var selectAllCheckbox = document.getElementById('select_all_checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
      checkboxes[i].checked = selectAllCheckbox.checked;
    }
  }
</script>
@stop