<?php

namespace App\Exports;

use App\Models\Cabang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CabangExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cabang::select("cabang_id", "nama_cabang", "alamat", "telepon")->get();
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function headings(): array
    {
        return ["cabang_id", "nama_cabang", "alamat", "telepon"];
    }
}
