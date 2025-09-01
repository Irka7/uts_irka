{{-- <div class="modal fade" id="formPengajuanBarangModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Data Pengajuan Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="pengajuanbarang" method="post">
                    @csrf
                    <div id="method"></div>
                    <div class="method"></div>

                    <div class="form-group row">
                        <label for="nama_pengaju" class="col-sm-4 col-form-label">Nama Pengaju</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_pengaju" name="nama_pengaju" placeholder="Kode Pelanggan">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="nama_barang" class="col-sm-4 col-form-label">Nama Barang</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Pelanggan">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="tanggal_pengajuan" class="col-sm-4 col-form-label">Tanggal Pengajuan</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" id="tanggal_pengajuan" name="tanggal_pengajuan" placeholder="tanggal_pengajuan">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="qty" class="col-sm-4 col-form-label">QTY</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="qty" name="qty" placeholder="No HP">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}


{{-- Modal Tambah --}}
<div class="modal fade" id="formPengajuanbarangModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Data Pengajuan Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="pengajuan_barang" method="post">
                    @csrf
                    <div id="method"></div>
                    <div class="method"></div>

                    <div class="form-group row">
                        <label for="nama_pengaju" class="col-sm-4 col-form-label">Nama Pengaju</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_pengaju" name="nama_pengaju" placeholder="Nama Pengaju">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="nama_barang" class="col-sm-4 col-form-label">Nama Barang</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="tanggal_pengajuan" class="col-sm-4 col-form-label">Tanggal Pengajuan</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" id="tanggal_pengajuan" name="tanggal_pengajuan" placeholder="Tanggal Pengajuan">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="qty" class="col-sm-4 col-form-label">QTY</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="qty" name="qty" placeholder="QTY">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade" id="formImport" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Import Data Pengajuan Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('import-pengajuan') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="jenis">File Excel</label>
                            <input type="file" id="import" name="import">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
                </div>
            </div>
        </div>
    </div>

