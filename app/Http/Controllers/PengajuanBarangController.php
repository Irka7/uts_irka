<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan_Barang;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StorePengajuan_BarangRequest;
use App\Http\Requests\UpdatePengajuan_BarangRequest;
use App\Exports\PengajuanBarang;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PengajuanImport;
use Barryvdh\DomPDF\PDF;

class PengajuanBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['pengajuan__barangs'] = Pengajuan_Barang::orderBy('created_at', 'DESC')->get();
        return view('pengajuan.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePengajuan_BarangRequest $request)
    {
        Pengajuan_Barang::create($request->all());

        DB::commit();

        return redirect('pengajuan_barang')->with('success', 'Data Pengajuan Barang Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengajuan_Barang $pengajuan_Barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengajuan_Barang $pengajuan_Barang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePengajuan_BarangRequest $request, Pengajuan_Barang $pengajuan_Barang, $id)
    {
        $pengajuan_Barang->find($id)->update($request->all());

        return redirect('pengajuan_barang')->with('success', 'Data Pengajuan Barang berhasil diubah!');
    }

    public function exportData()
    {
        $date = date('Y-m-d');
        return Excel::download(new PengajuanBarang, $date.'_pengajuan.xlsx');
    }

    public function importData()
    {
        Excel::import(new PengajuanImport, request()->file('import'));

        return redirect()->back()->with('success', 'Import data pengajuan berhasil!');
    }

    public function exportPDF()
    {
        $data = Pengajuan_Barang::all();

        $pdf = PDF::loadview('pengajuan.pdf', ['pengajuan__barang' => $data]);
        return $pdf->download('pengajuan.pdf');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengajuan_Barang $pengajuan_Barang, $id)
    {
        $pengajuan_Barang->find($id)->delete();

        return redirect('pengajuan_barang')->with('success', 'Data Pengajuan Barang berhasil dihapus!');
    }
}
