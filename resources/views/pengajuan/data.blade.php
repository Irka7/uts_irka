<table class="table table-compact table-stripped" id="data-pengajuanbarang">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pengaju</th>
            <th>Nama Barang</th>
            <th>Tanggal Pengajuan</th>
            <th>Qty</th>
            <th>Terpenuhi</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pengajuan__barangs as $p)
            <tr>
                <td>{{ $i = !isset($i)?$i=1:++$i }}</td>
                <td>{{ $p->nama_pengaju }}</td>
                <td>{{ $p->nama_barang }}</td>
                <td>{{ $p->tanggal_pengajuan }}</td>
                <td>{{ $p->qty }}</td>
                <td>
                    @livewire('pengajuan-terpenuhi', ['model' => $p, 'field' => 'terpenuhi'], key($p->id))
                </td>
                <td>
                    <button class="btn btn-info" data-toggle="modal" data-target="#formPengajuanbarangModal" data-mode="edit" data-id="{{ $p->id }}" data-nama_pengaju="{{ $p->nama_pengaju }}" data-nama_barang="{{ $p->nama_barang }}" data-tanggal_pengajuan="{{ $p->tanggal_pengajuan }}" data-qty="{{ $p->qty }}"><i class="fas fa-edit"></i></button>
                    <form action="pengajuan_barang/{{ $p->id }}" style="display: inline" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
