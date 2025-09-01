@extends('layout')

@push('style')

@endpush

@section('content')

<section class="content">

    <!-- Default box -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Title</h3>

        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
            <i class="fas fa-minus"></i>
          </button>
          <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#formPengajuanbarangModal">
            Tambah Produk
        </button>

        <a href="{{ route('export-pengajuan') }}" class="btn btn-success">
            <i class="fa fa-file-excel"></i> Export
        </a>

        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#formImport">
            <i class="fas fa-file-excel"></i> Import
        </button>

        <a href="/pdf" class="btn btn-danger">
            <i class="fa fa-file-pdf"></i> Export
        </a>
        <div class="mt-3">
            @include('pengajuan.data')
        </div>
      </div>
      <!-- /.card-body -->
      <div class="card-footer">
        Footer
      </div>
      <!-- /.card-footer-->
    </div>
    <!-- /.card -->

    @include('pengajuan.modal')
  </section>
@endsection

@push('script')
<script>
        $('.alert-success').fadeTo(2000,500).slideUp(500, function(){
            $('.alert-success').slideUp(500)
        })

        $('.alert-danger').fadeTo(2000,500).slideUp(500, function(){
            $('.alert-danger').slideUp(500)
        })
    $(function(){
      $('#data-pengajuanbarang').DataTable()

      $('.btn-delete').on('click', function(e){
                e.preventDefault()
                let nama_pengaju = $(this).closest('tr').find('td:eq(1)').text()
                Swal.fire({
                    title: 'Hapus Data',
                    html: `Apakah data <b>${nama_pengaju}</b>`,
                    icon: 'error',
                    showDenyButton: true,
                    focusConfirm: false,
                    denyButtonText: 'Tidak',
                    confirmButtonText: 'Ya',
                }).then((result) => {
                    if (result.isConfirmed) $(e.target).closest('form').submit()
                else swal.close()
                })
            })

      $('#formPengajuanbarangModal').on('show.bs.modal', function(e){
          const btn = $(e.relatedTarget)
          console.log(btn.data('mode'))
          const mode = btn.data('mode')
          const nama_pengaju = btn.data('nama_pengaju')
          const nama_barang = btn.data('nama_barang')
          const tanggal_pengajuan = btn.data('tanggal_pengajuan')
          const qty = btn.data('qty')
          const id = btn.data('id')
          const modal = $(this)
          console.log(mode)
          if(mode === 'edit'){
              modal.find('.modal-title').text('Edit Data Pengajuan Barang')
              modal.find('#nama_pengaju').val(nama_pengaju)
              modal.find('#nama_barang').val(nama_barang)
              modal.find('#tanggal_pengajuan').val(tanggal_pengajuan)
              modal.find('#qty').val(qty)
              modal.find('.modal-body form').attr('action', '{{ url('pengajuan_barang') }}/'+id)
              modal.find('#method').html('@method('PATCH')')
          }else{
              modal.find('.modal-title').text('Input Data Pengajuan Barang')
              modal.find('#nama_pengaju').val('')
              modal.find('#nama_barang').val('')
              modal.find('#tanggal_pengajuan').val('')
              modal.find('#qty').val('')
              modal.find('#method').html('')
              modal.find('.modal-body form').attr('action', '{{ url("pengajuan_barang") }}')
          }
      })
  })
</script>
@endpush
