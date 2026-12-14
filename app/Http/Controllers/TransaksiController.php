<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,menunggu_konfirmasi,paid'
        ]);

        $transaksi = Transaksi::with('pesanan')->findOrFail($id);

        $transaksi->status = $request->status;
        $transaksi->save();

        if ($transaksi->pesanan) {

            if ($request->status === 'paid') {

                $transaksi->pesanan->update([
                    'status_pesanan' => 'selesai'
                ]);
            }

            elseif ($request->status === 'menunggu_konfirmasi') {

                $transaksi->pesanan->update([
                    'status_pesanan' => 'diproses'
                ]);
            }

            elseif ($request->status === 'pending') {

                $transaksi->pesanan->update([
                    'status_pesanan' => 'menunggu_pembayaran'
                ]);
            }
        }

        return back()->with('success', 'Status transaksi & pesanan berhasil diperbarui.');
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $transaksi = Transaksi::where('transaksi_id', $id)->firstOrFail();

        if ($transaksi->bukti_pembayaran) {
            Storage::disk('public')->delete($transaksi->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        $transaksi->bukti_pembayaran = $path;
        $transaksi->status = 'menunggu_konfirmasi';
        $transaksi->save();

        if ($transaksi->pesanan) {
            $pesanan = $transaksi->pesanan;

            $pesanan->update([
                'status_pesanan' => 'diproses',
            ]);

            foreach ($pesanan->itemPesanan as $item) {
                $produk = $item->produk;

                if ($produk) {
                    $produk->stok = max(0, $produk->stok - $item->jumlah);
                    $produk->save();
                }
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Bukti pembayaran berhasil diupload.');
    }
}
