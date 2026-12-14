<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Ulasan;
use App\Models\Pesanan;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string'
        ]);

        $user = Auth::user();

        if (!$user || !$user->pelanggan) {
            return back()->with('error', 'Anda belum terdaftar sebagai pelanggan.');
        }

        $pelangganId = $user->pelanggan->pelanggan_id;

        // CEK LAGI agar tidak bisa bypass
        $bolehUlasan = Pesanan::where('pelanggan_id', $pelangganId)
            ->whereHas('transaksi', function ($q) {
                $q->where('status', 'paid');
            })
            ->whereHas('itemPesanan', function ($q) use ($request) {
                $q->where('produk_id', $request->produk_id);
            })
            ->exists();

        if (!$bolehUlasan) {
            return back()->with('error', 'Anda belum membeli produk ini atau belum melakukan pembayaran.');
        }

        // Cegah 1 user 2x review satu produk
        $sudahUlas = Ulasan::where('produk_id', $request->produk_id)
            ->where('pelanggan_id', $pelangganId)
            ->exists();

        if ($sudahUlas) {
            return back()->with('error', 'Anda sudah memberikan ulasan pada produk ini.');
        }

        Ulasan::create([
            'ulasan_id'   => 'ULAS-' . strtoupper(Str::random(8)),
            'produk_id' => $request->produk_id,
            'pelanggan_id' => $pelangganId,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim');
    }
}
