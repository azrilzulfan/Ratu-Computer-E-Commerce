<?php

namespace App\Imports;

use App\Models\Cabang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CabangImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Cabang([
            'cabang_id'     => $row['cabang_id'],
            'nama_cabang'    => $row['nama_cabang'],
            'alamat' => $row['alamat'],
            'telepon' => $row['telepon'],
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
            'cabang_id' => 'required',
            'nama_cabang' => 'required',
            'alamat' => 'required',
            'telepon' => 'required'
        ];
    }
}
