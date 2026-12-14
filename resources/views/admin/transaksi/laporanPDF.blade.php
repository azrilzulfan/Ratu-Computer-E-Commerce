<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Transaksi</title>
    <style>
        @page {
            margin: 30px 30px 40px 30px;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        .kop-wrapper {
            width: 100%;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #111827;
        }

        .kop-logo {
            float: left;
            width: 70px;
            text-align: center;
        }

        .kop-logo img {
            max-width: 60px;
            max-height: 60px;
        }

        .kop-text {
            margin-left: 80px;
        }

        .kop-text .nama-perusahaan {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-text .sub-judul {
            font-size: 12px;
            margin-top: 2px;
        }

        .kop-text .alamat {
            font-size: 10px;
            margin-top: 4px;
            color: #4b5563;
        }

        .judul-laporan {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 6px;
            margin-bottom: 4px;
        }

        .info-laporan {
            font-size: 10px;
            margin-bottom: 10px;
        }

        .info-laporan table {
            width: 100%;
        }

        .info-laporan td {
            vertical-align: top;
        }

        .info-laporan .label {
            width: 90px;
        }

        .tabel-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .tabel-data th,
        .tabel-data td {
            border: 1px solid #9ca3af;
            padding: 5px 4px;
        }

        .tabel-data th {
            background-color: #e5e7eb;
            font-size: 10px;
            text-transform: uppercase;
            text-align: center;
        }

        .tabel-data td {
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .small {
            font-size: 9px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .mt-4 {
            margin-top: 16px;
        }

        .ttd-wrapper {
            width: 100%;
            margin-top: 30px;
        }

        .ttd-kanan {
            width: 220px;
            float: right;
            text-align: left;
            font-size: 10px;
        }

        .ttd-kanan .nama {
            margin-top: 60px;
            text-decoration: underline;
            font-weight: bold;
        }

        .ttd-kanan .jabatan {
            margin-top: 2px;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #6b7280;
        }

        .item-produk {
            margin-bottom: 2px;
        }

        .item-produk span.qty {
            color: #6b7280;
        }
    </style>
</head>
<body>
@php
    $tanggalCetak = now()->timezone('Asia/Jakarta');
@endphp

    <!-- KOP / HEADER -->
    <div class="kop-wrapper clearfix">
        <div class="kop-logo">
            <img src="{{ public_path('img/logo.png') }}" alt="Ratu Computer Logo">
        </div>
        <div class="kop-text">
            <div class="nama-perusahaan">
                RATU COMPUTER
            </div>
            <div class="sub-judul">
                Laporan Data Transaksi
            </div>
        </div>
    </div>

    <!-- JUDUL & INFO -->
    <div class="judul-laporan">
        LAPORAN DATA TRANSAKSI
    </div>

    <div class="info-laporan">
        <table>
            <tr>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ $tanggalCetak->format('d F Y H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Jumlah Data</td>
                <td>: {{ $transaksi->count() }} transaksi</td>
            </tr>
        </table>
    </div>

    <!-- TABEL DATA -->
    <table class="tabel-data">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 80px;">Kode</th>
                <th style="width: 120px;">Pelanggan</th>
                <th>Item Pesanan</th>
                <th style="width: 80px;">Total</th>
                <th style="width: 70px;">Metode</th>
                <th style="width: 70px;">Status</th>
                <th style="width: 85px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($transaksi as $index => $item)
            @php
                $pelangganNama = optional($item->pesanan->pelanggan->user)->nama;
                $totalHarga    = $item->pesanan->total_harga ?? 0;
                $statusLabel   = ucfirst(str_replace('_', ' ', $item->status));
            @endphp
            <tr>
                <td class="text-center small">
                    {{ $index + 1 }}
                </td>
                <td class="text-center small">
                    {{ $item->transaksi_id }}
                </td>
                <td class="text-left small">
                    {{ $pelangganNama ?: '-' }}
                </td>
                <td class="text-left small">
                    @if($item->pesanan && $item->pesanan->itemPesanan->count())
                        @foreach ($item->pesanan->itemPesanan as $pesanan)
                            <div class="item-produk">
                                {{ $pesanan->produk->nama_produk ?? '-' }}
                                <span class="qty">(x{{ $pesanan->jumlah }})</span>
                            </div>
                        @endforeach
                    @else
                        -
                    @endif
                </td>
                <td class="text-right small">
                    {{ number_format($totalHarga, 0, ',', '.') }}
                </td>
                <td class="text-center small">
                    {{ strtoupper($item->metode) }}
                </td>
                <td class="text-center small">
                    {{ $statusLabel }}
                </td>
                <td class="text-center small">
                    {{ $item->tanggal_transaksi ? \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') : '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="no-data">
                    Tidak ada data transaksi untuk ditampilkan.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</body>
</html>
