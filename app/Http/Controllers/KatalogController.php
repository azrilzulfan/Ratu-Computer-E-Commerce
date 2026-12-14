<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\KategoriProduk;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriProduk::all();

        $produk = Produk::query();

        // SEARCH
        if ($request->filled('search')) {
            $produk->where(function ($q) use ($request) {
                $q->where('produk_id', 'ilike', "%{$request->search}%")
                ->orWhere('nama_produk', 'ilike', "%{$request->search}%")
                ->orWhere('deskripsi', 'ilike', "%{$request->search}%")
                ->orWhere('harga', 'ilike', "%{$request->search}%")
                ->orWhere('stok', 'ilike', "%{$request->search}%");

                // Cari kategori berdasarkan nama kategori
                $q->orWhereHas('kategori', function ($k) use ($request) {
                    $k->where('nama_kategori', 'ilike', "%{$request->search}%");
                });

                // Cari cabang berdasarkan nama cabang
                $q->orWhereHas('cabang', function ($c) use ($request) {
                    $c->where('nama_cabang', 'ilike', "%{$request->search}%");
                });
            });
        }

        // Filter kategori multiple
        if ($request->filled('kategori')) {
            $produk->whereIn('kategori_id', $request->kategori);
        }

        // Sorting
        if ($request->sort === 'low') {
            $produk->orderBy('harga', 'asc');
        } elseif ($request->sort === 'high') {
            $produk->orderBy('harga', 'desc');
        } else {
            $produk->orderBy('created_at', 'desc');
        }

        return view('pages.katalog', [
            'kategori'        => $kategori,
            'produk'          => $produk->paginate(12)->withQueryString(),
            'selectedKategori'=> $request->kategori ?? [],
            'selectedSort'    => $request->sort,
        ]);
    }
}
