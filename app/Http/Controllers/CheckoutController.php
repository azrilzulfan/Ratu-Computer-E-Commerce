<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ItemPesanan;
use App\Models\Transaksi;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'metode' => 'required|string',
        ]);

        $user = Auth::user();
        if (! $user || ! $user->pelanggan) {
            abort(403, 'Hanya pelanggan yang dapat melakukan checkout.');
        }

        $pelangganId = $user->pelanggan->pelanggan_id;

        // Ambil keranjang beserta item & produk
        $keranjang = Keranjang::with(['item.produk'])
            ->where('pelanggan_id', $pelangganId)
            ->first();

        if (! $keranjang || $keranjang->item->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        // Hitung total harga
        $totalHarga = 0;
        foreach ($keranjang->item as $item) {
            $totalHarga += $item->produk->harga * $item->jumlah;
        }

        // Generate ID
        $pesananId   = 'PS' . Str::upper(Str::random(10));
        $transaksiId = 'TR' . Str::upper(Str::random(10));

        DB::transaction(function () use (
            $keranjang,
            $pelangganId,
            $totalHarga,
            $request,
            $pesananId,
            $transaksiId
        ) {
            // Simpan Pesanan
            Pesanan::create([
                'pesanan_id'     => $pesananId,
                'pelanggan_id'   => $pelangganId,
                'status_pesanan' => 'menunggu_pembayaran',
                'total_harga'    => $totalHarga,
            ]);

            // Simpan item pesanan
            foreach ($keranjang->item as $item) {
                ItemPesanan::create([
                    'item_pesanan_id' => 'IP' . Str::upper(Str::random(10)),
                    'pesanan_id'      => $pesananId,
                    'produk_id'       => $item->produk_id,
                    'jumlah'          => $item->jumlah,
                    'harga_satuan'    => $item->produk->harga,
                ]);
            }

            // Simpan transaksi
            Transaksi::create([
                'transaksi_id'      => $transaksiId,
                'pesanan_id'        => $pesananId,
                'metode'            => $request->metode,
                'status'            => 'pending',
                'tanggal_transaksi' => now(),
            ]);

            // Hapus keranjang
            $keranjang->item()->delete();
        });

        return redirect()->route('pembayaran.instruksi', $pesananId);
    }
}
