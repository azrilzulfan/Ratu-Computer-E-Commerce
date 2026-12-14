<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriProduk;
use App\Models\Produk;

class BerandaController extends Controller
{

    public function index(Request $request)
    {
        $produk = Produk::inRandomOrder()->limit(8)->get();

        $kategori = KategoriProduk::all();
        // Random Gambar Kategori
        $kategoriGambar = [];

        foreach ($kategori as $k) {

            $kategoriId = $k->kategori_id;

            $randomProduk = Produk::where('kategori_id', $kategoriId)
                ->inRandomOrder()
                ->first();

            $kategoriGambar[$kategoriId] = $randomProduk?->gambar ?? null;
        }

        return view('pages.beranda', compact('produk', 'kategori', 'kategoriGambar'));
    }
}
