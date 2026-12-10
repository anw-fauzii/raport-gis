<!-- Modal tambah  -->
<div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Rencana {{$title}}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="{{route('rencana-proactive.store')}}" method="POST">
            @csrf
            <div class="modal-body">
            <input type="hidden" name="kelas_id" value="{{$kelas->id}}">
            <div class="table-responsive">
                  <table class="table table-bordered table-hover">
                    <thead class="bg-primary">
                      <tr>
                        <th class="text-center">Butir Sikap Spiritual</th>
                        <th class="text-center">Pilih</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Pilih Semua Butir Sikap</td>
                        <td><input type="checkbox" id="select_all_checkbox" onchange="toggleSelectAll()"class="form-check-input mx-0"></td>
                      </tr>
                      @foreach ($data_all as $item)
                      <tr class="sikap">
                            <td colspan="2">
                              {{$item->id}}. {!! $item->judul !!}
                            </td>
                      </tr>
                        @foreach ($item->standar_lulusan_kompetensi as $kompetensi)
                            <tr class="sikap">
                            <td>
                              {{$kompetensi->id}}. {{$kompetensi->kompetensi}}
                              <ul style="margin-top: 4px; margin-bottom: 4px; padding-left: 16px;">
                                @foreach ($kompetensi->standar_lulusan_sub_kompetensi as $sub_kompetensi)
                                    <li style="margin-bottom: 3px;">{{$sub_kompetensi->sub_kompetensi}}</li>
                                @endforeach
                                
                              </ul>
                            </td>
                            <td><input type="checkbox" name="standar_lulusan_kompetensi_id[]" value="{{$kompetensi->id}}" class="form-check-input mx-0"></td>
                      </tr>
                        @endforeach
                      @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
            <div class="modal-footer justify-content-end">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="submit" onclick="submitForm(this);" class="btn btn-primary">Simpan</button>
            </div>
        </form>
        </div>
    </div>
</div>
<!-- End Modal tambah -->