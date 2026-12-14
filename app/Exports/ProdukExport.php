<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProdukExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Produk::select("produk_id", "nama_produk", "kategori_id", "cabang_id", "deskripsi","harga", "stok")->get();
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function headings(): array
    {
        return ["produk_id", "nama_produk", "kategori_id", "cabang_id", "deskripsi","harga", "stok"];
    }
}
