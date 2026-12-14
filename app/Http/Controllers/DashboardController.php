<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\Pelanggan;

class DashboardController extends Controller
{
    public function index()
    {
        // Total
        $jumlahProduk     = Produk::count();
        $jumlahTransaksi  = Pesanan::count();
        $jumlahPelanggan  = Pelanggan::count();

        // Pendapatan hanya dari transaksi paid
        $totalPendapatan = Transaksi::where('status', 'paid')
            ->join('pesanan', 'transaksi.pesanan_id', '=', 'pesanan.pesanan_id')
            ->sum('pesanan.total_harga');

        // STATUS PESANAN
        $countMenungguPembayaran = Pesanan::where('status_pesanan', 'menunggu_pembayaran')->count();
        $countDiproses           = Pesanan::where('status_pesanan', 'diproses')->count();
        $countSelesai           = Pesanan::where('status_pesanan', 'selesai')->count();

        // STATUS TRANSAKSI
        $countPaid        = Transaksi::where('status', 'paid')->count();
        $countPending     = Transaksi::where('status', 'pending')->count();
        $countKonfirmasi  = Transaksi::where('status', 'menunggu_konfirmasi')->count();

        // Data untuk chart transaksi (donut)
        $statusLabels = ['Paid', 'Pending', 'Menunggu Konfirmasi'];
        $statusData   = [$countPaid, $countPending, $countKonfirmasi];

        // Transaksi terbaru (ambil dari pesanan + relasi transaksi + pelanggan)
        $transaksiTerbaru = Pesanan::with(['transaksi', 'pelanggan.user'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahProduk',
            'jumlahTransaksi',
            'jumlahPelanggan',
            'totalPendapatan',
            'countMenungguPembayaran',
            'countDiproses',
            'countSelesai',
            'countPaid',
            'countPending',
            'countKonfirmasi',
            'statusLabels',
            'statusData',
            'transaksiTerbaru'
        ));
    }
}
