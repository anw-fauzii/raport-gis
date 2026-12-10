@extends('adminlte::page')

@section('title', 'Nilai KI-1/Sikap Spiritual')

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
        <h3 class="card-title"><i class="fas fa-book"></i> {{$title}}</h3>
        <div class="card-tools">
        </div>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table cellspacing="0" class="table-bordered" style="width: 100%; border-collapse: collapse;">

    <tr class="heading">
        <th style="width: 6%;">NO</th>
        <th style="width: 94%;">KOMPETENSI</th>
    </tr>

    @foreach ($data as $item)
        {{-- BARIS UTAMA --}}
        <tr class="sikap">
            <td style="vertical-align: top;">{{ $item->id }}</td>
            <td>{!! $item->judul !!}</td>
        </tr>

        {{-- DAFTAR KOMPETENSI DI DALAMNYA --}}
        @foreach ($item->standar_lulusan_kompetensi as $kompetensi)
            <tr class="sikap">
                <td style="vertical-align: top;">{{ $kompetensi->id }}</td>
                <td>
                    <div style="font-weight: 600; margin-bottom: 4px;">
                        {{ $kompetensi->kompetensi }}
                    </div>

                    {{-- SUB KOMPETENSI --}}
                    @if($kompetensi->standar_lulusan_sub_kompetensi->count())
                        <ul style="margin: 4px 0 4px 18px; padding: 0;">
                            @foreach ($kompetensi->standar_lulusan_sub_kompetensi as $sub_kompetensi)
                                <li style="margin-bottom: 3px; line-height: 1.4;">
                                    {{ $sub_kompetensi->sub_kompetensi }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </td>
            </tr>
        @endforeach
    @endforeach
</table>

      <br>
        </div>
      </div>
    </div>
    <!-- /.card -->
  </div>

</div>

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