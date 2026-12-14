@extends('layouts.app')

@section('content')

@php
    $metode = $pesanan->transaksi->metode ?? 'bri';
    $rekeningMetode = $rekening[$metode] ?? null;
@endphp

<div
    class="max-w-5xl mx-auto mt-10 mb-20"
    x-data="{
        show: false,
        copied: false,
        copy(text) {
            navigator.clipboard.writeText(text).then(() => {
                this.copied = true;

                // toast global (kalau ada)
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'Nomor rekening tersalin ke clipboard.', type: 'success' }
                }));

                setTimeout(() => this.copied = false, 1500);
            });
        }
    }"
    x-init="show = true"
    x-cloak
>
    <!-- Breadcrumb / Header kecil -->
    <div
        class="flex items-center gap-2 text-sm text-gray-500 mb-6"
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
                <a href="{{ route('pesanan.pelanggan') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                    Pesanan Saya
                </a>
                <span>/</span>
                <span>Checkout</span>
                <span>/</span>
                <span class="text-[#111827] font-medium">Pembayaran</span>
            </div>
        </div>
    </div>

    <!-- Card utama -->
    <div
        class="bg-white rounded-2xl shadow-lg overflow-hidden border border-[#E5E7EB]"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
    >
        <!-- Header gradient -->
        <div class="bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000] px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-[11px] text-white/80 tracking-wide uppercase">Instruksi Pembayaran</p>
                <h1 class="text-xl font-semibold text-white mt-1">
                    Pesanan #{{ $pesanan->pesanan_id }}
                </h1>
            </div>

            <div class="text-right text-white">
                <p class="text-[11px] opacity-80">Status</p>
                <p class="text-sm font-semibold uppercase">
                    {{ strtoupper(str_replace('_', ' ', $pesanan->status_pesanan)) }}
                </p>
            </div>
        </div>

        <!-- Isi -->
        <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-8 bg-[#F9FAFB]">
            <!-- Kiri: ringkasan & detail pesanan -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Ringkasan pembayaran -->
                <div class="border border-[#E5E7EB] rounded-xl p-4 bg-white shadow-sm">
                    <h2 class="font-semibold mb-3 text-gray-800 text-sm md:text-base">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">ID Pesanan</span>
                            <span class="font-semibold text-gray-800">{{ $pesanan->pesanan_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode Pembayaran</span>
                            <span class="font-semibold text-gray-800 uppercase">
                                {{ $metode }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Total Tagihan</span>
                            <span class="font-bold text-[#0095E6] text-base">
                                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Detail pesanan -->
                <div class="border border-[#E5E7EB] rounded-xl p-4 bg-white shadow-sm">
                    <h3 class="font-semibold mb-3 text-gray-800 text-sm md:text-base">
                        Detail Pesanan
                    </h3>

                    <div class="divide-y divide-[#E5E7EB] text-sm">
                        @foreach($pesanan->itemPesanan as $item)
                            <div class="py-2 flex justify-between items-center">
                                <div class="mr-4">
                                    <p class="font-medium text-gray-800">
                                        {{ $item->produk->nama_produk }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $item->jumlah }} × Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    </p>
                                </div>
                                <p class="font-semibold text-gray-800">
                                    Rp {{ number_format($item->jumlah * $item->harga_satuan, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 pt-3 border-t border-dashed border-[#E5E7EB] flex justify-between text-sm">
                        <span class="font-semibold text-gray-700">Total</span>
                        <span class="font-bold text-[#0095E6]">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Info -->
                <p class="text-[11px] text-red-500 mt-1">
                    Setelah transfer, silakan upload bukti pembayaran di samping dan tunggu konfirmasi admin.
                </p>
            </div>

            <!-- Kanan: kartu rekening + upload bukti -->
            <div class="space-y-6">
                <!-- Kartu rekening -->
                @if($rekeningMetode)
                    <div class="border border-[#E5E7EB] rounded-xl p-4 bg-white shadow-sm">
                        <h3 class="font-semibold mb-3 text-gray-800 text-sm md:text-base">
                            Transfer ke Rekening
                        </h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Metode</span>
                                <span class="font-semibold text-gray-800">
                                    {{ $rekeningMetode['label'] }}
                                </span>
                            </div>

                            <div>
                                <p class="text-gray-500 text-xs mb-1">Nomor Tujuan</p>
                                <div class="flex items-center justify-between bg-[#F9FAFB] border border-[#E5E7EB] rounded-xl px-3 py-2">
                                    <span class="font-mono text-sm text-gray-800">
                                        {{ $rekeningMetode['nomor'] }}
                                    </span>

                                    <button
                                        type="button"
                                        class="text-xs px-3 py-1 rounded-lg border border-[#0095E6] text-[#0095E6]
                                               hover:bg-[#0095E6] hover:text-white transition-colors duration-150"
                                        @click="copy('{{ $rekeningMetode['nomor'] }}')"
                                    >
                                        <span x-show="!copied">Copy</span>
                                        <span x-show="copied" x-transition.opacity.duration.150ms>Tersalin ✓</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <p class="text-gray-500 text-xs mb-1">Nama Penerima</p>
                                <p class="font-medium text-gray-800">
                                    {{ $rekeningMetode['nama'] }}
                                </p>
                            </div>
                        </div>

                        <p class="mt-3 text-[11px] text-gray-500">
                            Pastikan nominal yang ditransfer sesuai dengan total tagihan agar verifikasi lebih cepat.
                        </p>
                    </div>
                @endif

                <!-- Upload bukti transfer -->
                <div class="border border-[#E5E7EB] rounded-xl p-4 bg-white shadow-sm">
                    <h3 class="font-semibold mb-3 text-gray-800 text-sm md:text-base">
                        Upload Bukti Transfer
                    </h3>

                    <form
                        action="{{ route('upload.bukti', $pesanan->transaksi->transaksi_id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-3"
                        x-data
                        @submit="
                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: { message: 'Mengirim bukti pembayaran...', type: 'info' }
                            }))
                        "
                    >
                        @csrf

                        <input
                            type="file"
                            name="bukti_pembayaran"
                            required
                            class="w-full text-sm border border-[#D1D5DC] px-4 py-2 rounded-xl bg-[#F9FAFB]
                                   focus:outline-none focus:ring-2 focus:ring-[#0095E6]/50 focus:border-transparent
                                   file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0
                                   file:bg-white file:text-xs file:font-medium file:text-gray-700
                                   hover:bg-white transition-colors duration-150"
                        >

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 text-white text-sm font-medium py-2.5 rounded-xl
                                   bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                   hover:shadow-md hover:-translate-y-0.5 active:scale-[0.98]
                                   transition-all duration-200"
                        >
                            Upload Bukti
                        </button>
                    </form>

                    @if (session('success'))
                        <div
                            class="mt-3 text-xs px-3 py-2 rounded-lg bg-green-50 text-green-700 border border-green-100"
                            x-data
                            x-init="
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: { message: '{{ addslashes(session('success')) }}', type: 'success' }
                                }))
                            "
                        >
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div
                            class="mt-3 text-xs px-3 py-2 rounded-lg bg-red-50 text-red-600 border border-red-100"
                            x-data
                            x-init="
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: { message: '{{ addslashes($errors->first()) }}', type: 'error' }
                                }))
                            "
                        >
                            {{ $errors->first() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
