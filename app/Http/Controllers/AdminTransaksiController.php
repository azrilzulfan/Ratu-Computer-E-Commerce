<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminTransaksiController extends Controller
{
    // Data Transaksi
    public function index(Request $request)
    {
        $query = Transaksi::with([
            'pesanan.pelanggan.user',
            'pesanan.itemPesanan.produk'
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('transaksi_id', 'ilike', "%{$search}%")
                ->orWhereHas('pesanan.pelanggan.user', function ($q) use ($search) {
                    $q->where('nama', 'ilike', "%{$search}%"); // ✅ ONLY NAMA
                })
                ->orWhereHas('pesanan.itemPesanan.produk', function ($q) use ($search) {
                    $q->where('nama_produk', 'ilike', "%{$search}%");
                });
        }

        // Sort
        $sortBy  = $request->get('sort_by', 'tanggal_transaksi');
        $sortDir = $request->get('sort_dir', 'desc');

        if (in_array($sortBy, ['transaksi_id', 'metode', 'status', 'tanggal_transaksi'])) {
            $query->orderBy($sortBy, $sortDir);
        }

        if ($sortBy === 'total_harga') {
            $query->join('pesanan', 'transaksi.pesanan_id', '=', 'pesanan.pesanan_id')
                ->orderBy('pesanan.total_harga', $sortDir)
                ->select('transaksi.*');
        }

        $transaksi = $query->get();

        return view('admin.transaksi.index', compact('transaksi'));
    }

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

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with([
            'pesanan.pelanggan.user',
            'pesanan.itemPesanan.produk'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('transaksi_id', 'ilike', "%{$search}%")
                ->orWhereHas('pesanan.pelanggan.user', function ($q) use ($search) {
                    $q->where('nama', 'ilike', "%{$search}%");
                })
                ->orWhereHas('pesanan.itemPesanan.produk', function ($q) use ($search) {
                    $q->where('nama_produk', 'ilike', "%{$search}%");
                });
        }

        $sortBy  = $request->get('sort_by', 'tanggal_transaksi');
        $sortDir = $request->get('sort_dir', 'desc');

        if (in_array($sortBy, ['transaksi_id', 'metode', 'status', 'tanggal_transaksi'])) {
            $query->orderBy($sortBy, $sortDir);
        }

        if ($sortBy === 'total_harga') {
            $query->join('pesanan', 'transaksi.pesanan_id', '=', 'pesanan.pesanan_id')
                ->orderBy('pesanan.total_harga', $sortDir)
                ->select('transaksi.*');
        }

        $transaksi = $query->get();

        $pdf = Pdf::loadView('admin.transaksi.laporanPDF', compact('transaksi'))
                    ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-transaksi.pdf');
    }
}
