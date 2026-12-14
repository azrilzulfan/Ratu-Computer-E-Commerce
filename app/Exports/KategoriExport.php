<?php

namespace App\Exports;

use App\Models\KategoriProduk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KategoriExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return KategoriProduk::select("kategori_id", "nama_kategori", "deskripsi")->get();
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function headings(): array
    {
        return ["kategori_id", "nama_kategori", "deskripsi"];
    }
}
