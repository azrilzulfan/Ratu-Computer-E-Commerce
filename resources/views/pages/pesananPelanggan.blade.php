@extends('layouts.app')

@section('content')
<div
    class="bg-[#F9FAFB] border border-[#E5E7EB] pt-10 pb-20 rounded-xl"
    x-data="{ show: false }"
    x-init="show = true"
    x-cloak
>
    <!-- Breadcrumb -->
    <div
        class="max-w-5xl mx-auto py-4 text-[14px] text-gray-500 flex items-center gap-2"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
    >
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2 text-[14px] text-gray-500">
                <a href="{{ route('beranda') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                    Beranda
                </a>
                <span>/</span>
                <a href="{{ route('profile.show') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                    Profil
                </a>
                <span>/</span>
                <span class="text-[#111827] font-medium">Pesanan Saya</span>
            </div>
        </div>
    </div>

    <div
        class="max-w-5xl mx-auto space-y-10"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
    >
        <!-- Alert jika masih ada pending pesanan di session -->
        @if($pendingPesananId)
            <div class="bg-[#FFF7ED] border border-[#FED7AA] text-[#9A3412] px-4 py-3 rounded-xl text-sm flex items-center justify-between gap-3 shadow-sm">
                <div>
                    <p class="font-semibold">Kamu masih punya pesanan yang belum dibayar.</p>
                    <p class="text-xs mt-1">
                        ID Pesanan:
                        <span class="font-mono px-1.5 py-0.5 rounded bg-white/60 border border-[#FED7AA]">
                            {{ $pendingPesananId }}
                        </span>
                    </p>
                </div>
                <a
                    href="{{ route('pembayaran.instruksi', ['pesanan_id' => $pendingPesananId]) }}"
                    class="inline-flex items-center justify-center bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                           text-white text-xs md:text-sm px-4 py-2 rounded-xl cursor-pointer
                           hover:opacity-95 hover:shadow-md active:scale-95 transition-all duration-200 whitespace-nowrap"
                >
                    Lanjutkan Pembayaran
                </a>
            </div>
        @endif

        <!-- PESANAN BERLANGSUNG -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">
                    Pesanan Berlangsung
                </h2>
                <p class="text-xs text-gray-500">
                    Status:
                    <span class="font-medium">
                        Menunggu Pembayaran / Diproses
                    </span>
                </p>
            </div>

            @if($pesananBerlangsung->isEmpty())
                <div class="bg-[#F3F4F6] border border-[#E5E7EB] rounded-xl p-6 text-sm text-gray-500 text-center">
                    Belum ada pesanan yang sedang berlangsung.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($pesananBerlangsung as $pesanan)
                        <div
                            class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-xl p-5 shadow-sm
                                   hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                        >
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-3">
                                <div>
                                    <p class="text-xs text-gray-400">
                                        ID Pesanan:
                                        <span class="font-mono text-gray-700">
                                            {{ $pesanan->pesanan_id }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Tanggal:
                                        {{ optional($pesanan->created_at)->format('d M Y H:i') ?? '-' }} WIB
                                    </p>
                                </div>

                                <div class="flex flex-col items-start md:items-end gap-1">
                                    <p class="text-sm text-gray-500">
                                        Total:
                                        <span class="font-semibold text-gray-900">
                                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                        </span>
                                    </p>

                                    @php
                                        $statusPesanan = $pesanan->status_pesanan;
                                        $statusTransaksi = optional($pesanan->transaksi)->status;
                                    @endphp

                                    <div class="flex flex-wrap gap-2 mt-1">
                                        {{-- Badge status pesanan --}}
                                        @if($statusPesanan === 'menunggu_pembayaran')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-semibold">
                                                Menunggu Pembayaran
                                            </span>
                                        @elseif($statusPesanan === 'diproses')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[11px] font-semibold">
                                                Diproses
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">
                                                {{ ucfirst($statusPesanan) }}
                                            </span>
                                        @endif

                                        {{-- Badge status transaksi --}}
                                        @if($statusTransaksi === 'paid')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-semibold">
                                                Transaksi: Paid
                                            </span>
                                        @elseif($statusTransaksi === 'pending')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-semibold">
                                                Transaksi: Pending
                                            </span>
                                        @elseif($statusTransaksi === 'menunggu_konfirmasi')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-semibold">
                                                Menunggu Konfirmasi Admin
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- List item produk -->
                            <div class="border-t border-[#E5E7EB] pt-3 mt-2 space-y-1">
                                @foreach($pesanan->itemPesanan as $item)
                                    <div class="flex justify-between text-xs text-gray-700">
                                        <span class="line-clamp-1">
                                            {{ $item->produk->nama_produk ?? '-' }}
                                        </span>
                                        <span class="ml-4 whitespace-nowrap">
                                            {{ $item->jumlah }} x
                                            Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex flex-wrap gap-3 justify-end items-center">
                                @if($statusPesanan === 'menunggu_pembayaran')
                                    <a
                                        href="{{ route('pembayaran.instruksi', ['pesanan_id' => $pesanan->pesanan_id]) }}"
                                        class="inline-flex items-center justify-center
                                               bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                               text-white text-xs md:text-sm px-4 py-2 rounded-xl cursor-pointer
                                               hover:opacity-95 hover:shadow-md active:scale-95
                                               transition-all duration-200"
                                    >
                                        Lanjutkan Pembayaran
                                    </a>
                                @endif

                                @if($statusTransaksi === 'menunggu_konfirmasi')
                                    <span class="text-[11px] text-gray-500">
                                        Bukti transfer sudah diupload, menunggu konfirmasi admin.
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- RIWAYAT PESANAN -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">
                    Riwayat Pesanan
                </h2>
                <p class="text-xs text-gray-500">
                    Pesanan yang sudah selesai atau tidak aktif lagi.
                </p>
            </div>

            @if($riwayatPesanan->isEmpty())
                <div class="bg-[#F3F4F6] border border-[#E5E7EB] rounded-xl p-6 text-sm text-gray-500 text-center">
                    Belum ada riwayat pesanan.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($riwayatPesanan as $pesanan)
                        <div
                            class="bg-white border border-[#E5E7EB] rounded-xl p-5 shadow-sm
                                   hover:shadow-md hover:-translate-y-1 transition-all duration-200"
                        >
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-3">
                                <div>
                                    <p class="text-xs text-gray-400">
                                        ID Pesanan:
                                        <span class="font-mono text-gray-700">
                                            {{ $pesanan->pesanan_id }}
                                        </span>
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Tanggal:
                                        {{ optional($pesanan->created_at)->format('d M Y H:i') ?? '-' }} WIB
                                    </p>
                                </div>

                                <div class="flex flex-col items-start md:items-end gap-1">
                                    <p class="text-sm text-gray-500">
                                        Total:
                                        <span class="font-semibold text-gray-900">
                                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                        </span>
                                    </p>

                                    @php
                                        $statusPesanan = $pesanan->status_pesanan;
                                        $statusTransaksi = optional($pesanan->transaksi)->status;
                                    @endphp

                                    <div class="flex flex-wrap gap-2 mt-1">
                                        {{-- Status pesanan --}}
                                        @if($statusPesanan === 'diproses')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[11px] font-semibold">
                                                Diproses
                                            </span>
                                        @elseif($statusPesanan === 'selesai')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-semibold">
                                                Selesai
                                            </span>
                                        @elseif($statusPesanan === 'dibatalkan')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-semibold">
                                                Dibatalkan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">
                                                {{ ucfirst($statusPesanan) }}
                                            </span>
                                        @endif

                                        {{-- Status transaksi --}}
                                        @if($statusTransaksi === 'paid')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-semibold">
                                                Transaksi: Paid
                                            </span>
                                        @elseif($statusTransaksi === 'pending')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-semibold">
                                                Transaksi: Pending
                                            </span>
                                        @elseif($statusTransaksi === 'menunggu_konfirmasi')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-semibold">
                                                Menunggu Konfirmasi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Detail item pesanan -->
                            <div class="border-t border-[#E5E7EB] pt-3 mt-2 space-y-1 text-xs text-gray-700">
                                @foreach($pesanan->itemPesanan as $item)
                                    <div class="flex justify-between">
                                        <span class="line-clamp-1">
                                            {{ $item->produk->nama_produk ?? '-' }}
                                        </span>
                                        <span class="ml-4 whitespace-nowrap">
                                            {{ $item->jumlah }} x
                                            Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $riwayatPesanan->links() }}
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
