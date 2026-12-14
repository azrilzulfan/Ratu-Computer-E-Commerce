<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananPelangganController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user || ! $user->pelanggan) {
            abort(403, 'Hanya pelanggan yang dapat melihat pesanan.');
        }

        $pelangganId = $user->pelanggan->pelanggan_id;

        // Pesanan yang sedang berlangsung (menunggu_pembayaran, diproses)
        $pesananBerlangsung = Pesanan::with(['transaksi', 'itemPesanan.produk'])
            ->where('pelanggan_id', $pelangganId)
            ->whereIn('status_pesanan', ['menunggu_pembayaran', 'diproses'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Riwayat pesanan (selain status di atas)
        $riwayatPesanan = Pesanan::with(['transaksi', 'itemPesanan.produk'])
            ->where('pelanggan_id', $pelangganId)
            ->whereNotIn('status_pesanan', ['menunggu_pembayaran', 'diproses'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Pesanan terakhir yang belum dibayar dari session (optional)
        $pendingPesananId = session('pending_pesanan');

        return view('pages.pesananPelanggan', compact(
            'pesananBerlangsung',
            'riwayatPesanan',
            'pendingPesananId'
        ));
    }
}
