<?php

namespace App\Imports;

use App\Models\Pengajuan_Barang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengajuanImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if ($row['terpenuhi'] === null) {
            $row['terpenuhi'] = '0';
        }else{
            $row['terpenuhi'] = '1';
        }

        return new Pengajuan_Barang([
            'id' => $row['no'],
            'nama_pengaju' => $row['nama_pengaju'],
            'nama_barang' => $row['nama_barang'],
            'tanggal_pengajuan' => $row['tanggal_pengajuan'],
            'qty' => $row['qty'],
            'status' => $row['terpenuhi']
        ]);
    }

    public function headingRow(): int
    {
        return 3;
    }
}
