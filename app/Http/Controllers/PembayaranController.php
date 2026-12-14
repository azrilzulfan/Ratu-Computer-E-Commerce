<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Halaman instruksi pembayaran untuk satu pesanan.
     *
     * @param  string  $id  pesanan_id
     */
    public function instruksi(string $id)
    {
        $pesanan = Pesanan::with(['transaksi', 'itemPesanan.produk'])
            ->where('pesanan_id', $id)
            ->firstOrFail();

        $rekening = [
            'bri' => [
                'label' => 'BRI',
                'nomor' => '1234567890',
                'nama'  => 'Ratu Computer',
            ],
            'dana' => [
                'label' => 'DANA',
                'nomor' => '081234567890',
                'nama'  => 'Ratu Computer',
            ],
            'gopay' => [
                'label' => 'GOPAY',
                'nomor' => '081234567890',
                'nama'  => 'Ratu Computer',
            ],
        ];

        return view('pages.pembayaran', compact('pesanan', 'rekening'));
    }
}
