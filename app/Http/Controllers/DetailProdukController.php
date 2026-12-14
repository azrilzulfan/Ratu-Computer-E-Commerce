<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;

class DetailProdukController extends Controller
{
    public function index($slug)
    {
        $produk   = Produk::where('slug', $slug)->firstOrFail();
        $produkLain = Produk::inRandomOrder()
            ->where('produk_id', '!=', $produk->produk_id)
            ->limit(4)
            ->get();
        $kategori = KategoriProduk::all();

        $bolehUlasan = false;

        if (Auth::check() && Auth::user()->pelanggan) {
            $pelangganId = Auth::user()->pelanggan->pelanggan_id;
            $bolehUlasan = Pesanan::where('pelanggan_id', $pelangganId)
                ->whereHas('transaksi', function ($q) {
                    $q->where('status', 'paid');
                })
                ->whereHas('itemPesanan', function ($q) use ($produk) {
                    $q->where('produk_id', $produk->produk_id);
                })
                ->exists();
        }

        // Ambil semua ulasan produk ini
        $ulasan = Ulasan::where('produk_id', $produk->produk_id)->latest()->get();

        // Hitung rating average
        $rataRating = $ulasan->avg('rating') ?? 0;

        return view('pages.detailProduk', compact(
            'produk',
            'produkLain',
            'kategori',
            'bolehUlasan',
            'ulasan',
            'rataRating'
        ));
    }
}
