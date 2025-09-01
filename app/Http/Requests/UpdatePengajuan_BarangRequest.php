<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengajuan_BarangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_pengaju' => 'required',
            'nama_barang' => 'required',
            'tanggal_pengajuan' => 'required',
            'qty' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'nama_pengaju.required' => 'Nama Pengaju Belum Diedit!',
            'nama_barang.required' => 'Nama Barang Belum Diedit!',
            'tanggal_pengajuan.required' => 'Tanggal Belum Diedit!',
            'qty.required' => 'QTY Belum Diedit!',
        ];
    }
}
