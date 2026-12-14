<?php

namespace App\Imports;

use App\Models\Produk;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProdukImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Produk([
            'produk_id'   => $row['produk_id'],
            'nama_produk' => $row['nama_produk'],
            'kategori_id' => $row['kategori_id'],
            'cabang_id'   => $row['cabang_id'],
            'deskripsi'   => $row['deskripsi'],
            'harga'        => $row['harga'],
            'stok'         => $row['stok'],
            'slug'         => Str::slug($row['nama_produk']),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function rules(): array
    {
        return [
            'produk_id' => 'required',
            'nama_produk' => 'required',
            'kategori_id' => 'required',
            'cabang_id' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required',
            'stok' => 'required',
        ];
    }
}
