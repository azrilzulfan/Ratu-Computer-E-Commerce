<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\ItemKeranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $produk = collect();
        $user = Auth::user();

        if (!$user->pelanggan) {
            return abort(403, 'User tidak punya data pelanggan');
        }

        $pelanggan_id = $user->pelanggan->pelanggan_id;

        $keranjang = Keranjang::where('pelanggan_id', $pelanggan_id)->first();

        if (!$keranjang) {
            return view('pages.keranjang', [
                'items' => [],
                'produk' => Produk::latest()->take(6)->get()
            ]);
        }

        $items = $keranjang->item()->with('produk')->get();

        if ($items->isEmpty()) {
            $produk = Produk::latest()->take(8)->get();
        } else {
            $kategoriIds = $items->pluck('produk.kategori_id')->filter()->unique();

            $produk = Produk::whereIn('kategori_id', $kategoriIds)
                ->whereNotIn('produk_id', $items->pluck('produk_id'))
                ->take(8)
                ->get();
        }

        return view('pages.keranjang', compact('items', 'produk'));
    }

    // Tambah item ke keranjang
    public function tambah(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1'
        ]);

        $jumlah = (int) $request->jumlah;

        // 1. Keranjang user
        $keranjang = Keranjang::firstOrCreate(
            ['pelanggan_id' => Auth::user()->pelanggan->pelanggan_id],
            ['keranjang_id' => Str::upper(Str::random(12))]
        );

        // 2. Cek item di keranjang
        $item = ItemKeranjang::where('keranjang_id', $keranjang->keranjang_id)
            ->where('produk_id', $produk->produk_id)
            ->first();

        if ($item) {
            $jumlahBaru = $item->jumlah + $jumlah;

            $item->update([
                'jumlah' => $jumlahBaru,
                'total_harga' => $jumlahBaru * $produk->harga
            ]);

        } else {
            ItemKeranjang::create([
                'item_keranjang_id' => Str::upper(Str::random(12)),
                'keranjang_id'       => $keranjang->keranjang_id,
                'produk_id'          => $produk->produk_id,
                'jumlah'              => $jumlah,
                'total_harga'         => $jumlah * $produk->harga
            ]);
        }

        return redirect()->route('keranjang.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    // Update jumlah (+ / -)
    public function update(Request $request, $id)
    {
        $item = ItemKeranjang::with('produk')->findOrFail($id);

        $jumlah = max(1, (int) $request->jumlah);

        $item->update([
            'jumlah' => $jumlah,
            'total_harga' => $jumlah * $item->produk->harga
        ]);

        return back()->with('success', 'Jumlah diperbarui');
    }

    // Hapus item
    public function hapus($id)
    {
        $item = ItemKeranjang::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Item berhasil dihapus');
    }
}
