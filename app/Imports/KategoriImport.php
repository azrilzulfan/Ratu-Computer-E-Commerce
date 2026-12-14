<?php

namespace App\Imports;

use App\Models\KategoriProduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class KategoriImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new KategoriProduk([
            'kategori_id'     => $row['kategori_id'],
            'nama_kategori'    => $row['nama_kategori'],
            'deskripsi' => $row['deskripsi'],
            'slug' => Str::slug($row['nama_kategori']),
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
            'kategori_id' => 'required',
            'nama_kategori' => 'required',
            'deskripsi' => 'required'
        ];
    }
}
