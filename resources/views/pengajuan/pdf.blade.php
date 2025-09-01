<table class="table table-compact table-stripped" id="data-pengajuanbarang">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pengaju</th>
            <th>Nama Barang</th>
            <th>Tanggal Pengajuan</th>
            <th>Qty</th>
            <th>Terpenuhi</th>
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
            </tr>
        @endforeach
    </tbody>
</table>
