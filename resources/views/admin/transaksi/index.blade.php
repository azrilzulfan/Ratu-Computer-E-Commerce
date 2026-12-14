@extends('layouts.admin')

@section('content')

<div class="w-full px-4 sm:px-6 lg:px-8">
<div
    x-data="{ show: false }"
    x-init="show = true"
    x-cloak
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="space-y-6"
>
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-[#111827]">
                Daftar Transaksi
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Pantau dan kelola transaksi pelanggan di semua cabang.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 justify-end">
            <a
                href="{{ route('transaksi.export.pdf', request()->query()) }}"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#D1D5DC] bg-white px-4 py-2 text-xs md:text-sm font-semibold text-[#111827] hover:border-[#EA0000] hover:text-[#EA0000] hover:bg-[#FFF1F2] transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#EA0000">
                    <path d="M200-120q-17 0-28.5-11.5T160-160v-640q0-17 11.5-28.5T200-840h560q17 0 28.5 11.5T800-800v640q0 17-11.5 28.5T760-120H200Zm0-80h560v-640H200v640Zm120-80h80q33 0 56.5-23.5T480-360v-80q0-33-23.5-56.5T400-520h-80v240Zm240 0h80q17 0 28.5-11.5T680-320v-80q0-17-11.5-28.5T640-440h-80v240Zm-240-80v-80h40q8 0 14 6t6 14v40q0 8-6 14t-14 6h-40Zm240 0v-80h40q8 0 14 6t6 14v40q0 8-6 14t-14 6h-40Z"/>
                </svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <!-- Search -->
        <form method="GET" action="{{ route('transaksi.index') }}" class="w-full md:w-[320px]">
            <div class="flex items-center bg-white border border-[#D1D5DC]
                        rounded-xl px-4 py-2 shadow-sm focus-within:ring-2 focus-within:ring-[#0095E6]/40">
                <svg xmlns="http://www.w3.org/2000/svg"
                     height="20" width="20" fill="#99A1AF" class="flex-none"
                     viewBox="0 -960 960 960">
                    <path d="M784-120 532-372q-30 24-69 38t-83 14
                            q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840
                            q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400
                            q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760
                            q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari transaksi / pelanggan / kode"
                    value="{{ request('search') }}"
                    class="ml-3 bg-transparent text-[14px] md:text-[15px] text-[#45556C] w-full focus:outline-none"
                >
            </div>
        </form>

        <!-- Sort dropdown -->
        <div x-data="{ openSort: false }" class="relative">
            <button
                @click="openSort = !openSort"
                class="border border-[#D1D5DC] bg-white text-[#45556C] text-[14px] md:text-[15px] px-4 py-2 rounded-xl
                       inline-flex items-center justify-center gap-2 hover:bg-[#F3F4F6] hover:border-[#0095E6] transition"
                type="button"
            >
                <span>Urutkan</span>
                <svg xmlns="http://www.w3.org/2000/svg" height="18"
                     viewBox="0 -960 960 960" width="18" fill="#99A1AF">
                    <path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/>
                </svg>
            </button>

            <div
                x-show="openSort"
                x-transition
                @click.outside="openSort = false"
                class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl
                       border border-[#D1D5DC] py-2 z-50 text-sm"
            >
                <a href="?sort_by=tanggal_transaksi&sort_dir=asc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Tanggal Terlama
                </a>
                <a href="?sort_by=tanggal_transaksi&sort_dir=desc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Tanggal Terbaru
                </a>
                <a href="?sort_by=total_harga&sort_dir=asc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Total Termurah
                </a>
                <a href="?sort_by=total_harga&sort_dir=desc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Total Termahal
                </a>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="min-w-full text-sm" x-data="sortingTable">
                <thead class="border-b border-[#E4E7EC] bg-[#F9FAFB]">
                    <tr class="text-left text-[12px] md:text-[13px] text-[#6B7280] uppercase tracking-wide">

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a :href="makeUrl(nextSort('transaksi_id'))" class="flex items-center gap-2">
                                <span>Kode Transaksi</span>
                                <span x-text="sortIcon('transaksi_id')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-40 cursor-pointer">
                            <a :href="makeUrl(nextSort('pelanggan'))" class="flex items-center gap-2">
                                <span>Nama Pelanggan</span>
                                <span x-text="sortIcon('pelanggan')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[220px]">
                            <span>Item Pesanan</span>
                        </th>

                        <th class="p-3 min-w-[130px] cursor-pointer">
                            <a :href="makeUrl(nextSort('total_harga'))" class="flex items-center gap-2">
                                <span>Total Harga</span>
                                <span x-text="sortIcon('total_harga')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[150px] cursor-pointer">
                            <a :href="makeUrl(nextSort('metode'))" class="flex items-center gap-2">
                                <span>Metode Pembayaran</span>
                                <span x-text="sortIcon('metode')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a :href="makeUrl(nextSort('status'))" class="flex items-center gap-2">
                                <span>Status</span>
                                <span x-text="sortIcon('status')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a :href="makeUrl(nextSort('tanggal_transaksi'))" class="flex items-center gap-2">
                                <span>Tanggal</span>
                                <span x-text="sortIcon('tanggal_transaksi')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[90px]">
                            <span class="flex items-center gap-2">Bukti Bayar</span>
                        </th>

                        <th class="p-3 min-w-[120px] text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="text-[13px] md:text-[14px] text-[#111827]">
                    @if ($transaksi->isEmpty())
                        <tr>
                            <td colspan="9" class="text-center p-6 text-gray-500 text-sm">
                                Tidak ada data transaksi produk.
                            </td>
                        </tr>
                    @else
                        @foreach ($transaksi as $item)
                            <tr class="border-b border-[#F3F4F6] hover:bg-[#F9FAFB] transition">
                                <!-- Kode -->
                                <td class="p-3 align-top font-medium text-[#374151] whitespace-nowrap">
                                    {{ $item->transaksi_id }}
                                </td>

                                <!-- Pelanggan -->
                                <td class="p-3 align-top">
                                    <p class="font-semibold text-[#111827]">
                                        {{ $item->pesanan->pelanggan->user->nama }}
                                    </p>
                                </td>

                                <!-- Item Pesanan -->
                                <td class="p-3 align-top">
                                    <div class="text-[12px] md:text-[13px] text-[#4B5563] space-y-1">
                                        @foreach ($item->pesanan->itemPesanan as $pesanan)
                                            <div class="flex items-start justify-between gap-2">
                                                <span class="flex-1 line-clamp-1">
                                                    {{ $pesanan->produk->nama_produk }}
                                                </span>
                                                <span class="flex-none text-xs font-medium text-[#6B7280]">
                                                    x{{ $pesanan->jumlah }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <!-- Total Harga -->
                                <td class="p-3 align-top whitespace-nowrap font-semibold text-[#111827]">
                                    Rp {{ number_format($item->pesanan->total_harga ?? 0, 0, ',', '.') }}
                                </td>

                                <!-- Metode -->
                                <td class="p-3 align-top">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[11px] font-medium text-[#1D4ED8]">
                                        {{ strtoupper($item->metode) }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="p-3 align-top">
                                    @php
                                        $status = $item->status;
                                        $statusLabel = ucfirst(str_replace('_', ' ', $status));
                                        $statusClass =
                                            $status === 'paid' ? 'bg-green-600' :
                                            ($status === 'menunggu_konfirmasi' ? 'bg-red-500' : 'bg-yellow-600');
                                    @endphp
                                    <span class="inline-flex px-3 py-1 rounded-full text-center text-white text-[11px] font-medium whitespace-nowrap {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <!-- Tanggal -->
                                <td class="p-3 align-top whitespace-nowrap text-[12px] text-[#4B5563]">
                                    {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}
                                </td>

                                <!-- Bukti Bayar -->
                                <td class="p-3 align-top">
                                    @if($item->bukti_pembayaran)
                                        <a href="{{ Storage::url($item->bukti_pembayaran) }}" target="_blank"
                                           class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F3F4F6] hover:bg-[#E5E7EB] transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#0095E6">
                                                <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-480H200v480Zm280-80q-82 0-146.5-44.5T240-440q29-71 93.5-115.5T480-600q82 0 146.5 44.5T720-440q-29 71-93.5 115.5T480-280Zm0-60q56 0 102-26.5t72-73.5q-26-47-72-73.5T480-540q-56 0-102 26.5T306-440q26 47 72 73.5T480-340Zm0-100Zm0 60q25 0 42.5-17.5T540-440q0-25-17.5-42.5T480-500q-25 0-42.5 17.5T420-440q0 25 17.5 42.5T480-380Z"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs">Tidak ada</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td
                                    class="p-3 align-top text-center"
                                    x-data="{ showConfirm: false }"
                                >
                                    @if ($item->status == 'menunggu_konfirmasi')
                                        {{-- FORM KONFIRMASI (disubmit dari modal) --}}
                                        <form
                                            method="POST"
                                            action="{{ route('transaksi.konfirmasi', $item->transaksi_id) }}"
                                            x-ref="confirmForm"
                                            class="inline"
                                        >
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                        </form>

                                        {{-- BUTTON UTAMA --}}
                                        <button
                                            type="button"
                                            @click="showConfirm = true"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-[12px] font-semibold hover:bg-emerald-700 active:scale-[0.98] transition"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#FFFFFF">
                                                <path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/>
                                            </svg>
                                            <span>Konfirmasi</span>
                                        </button>

                                        {{-- MODAL KONFIRMASI --}}
                                        <template x-if="showConfirm">
                                            <div
                                                x-cloak
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
                                            >
                                                <div class="bg-white rounded-2xl shadow-2xl w-[90%] max-w-sm p-5">
                                                    <div class="flex items-start gap-3">
                                                        <div>
                                                            <h3 class="flex items-center justify-center gap-3 text-sm font-semibold text-[#111827]">
                                                                <div class="mt-1 w-9 h-9 rounded-full bg-emerald-50 flex items-center justify-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#059669">
                                                                        <path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/>
                                                                    </svg>
                                                                </div>
                                                                Konfirmasi pembayaran ini?
                                                            </h3>
                                                            <p class="mt-1 text-xs text-[#6B7280]">
                                                                Status transaksi akan diubah menjadi <span class="font-semibold">paid</span> dan pesanan ditandai <span class="font-semibold">selesai</span>.
                                                                Tindakan ini tidak dapat dibatalkan.
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <div class="mt-5 flex justify-center gap-3">
                                                        <button
                                                            type="button"
                                                            @click="showConfirm = false"
                                                            class="px-4 py-2 rounded-xl border border-[#D1D5DC] text-xs font-medium text-[#374151] bg-white hover:bg-gray-50 transition"
                                                        >
                                                            Batal
                                                        </button>
                                                        <button
                                                            type="button"
                                                            @click="$refs.confirmForm.submit()"
                                                            class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 active:scale-[0.98] transition"
                                                        >
                                                            Konfirmasi Pembayaran
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- PAGINATION TRANSAKSI -->
        @if (method_exists($transaksi, 'lastPage') && $transaksi->lastPage() > 1)
            <div class="mt-6 flex justify-center">
                <nav
                    class="flex items-center gap-3 bg-[#F3F4F6] px-4 py-2 rounded-xl shadow-sm text-xs"
                    aria-label="Navigasi halaman transaksi"
                >
                    {{-- Prev Button --}}
                    @if ($transaksi->onFirstPage())
                        <button
                            class="w-8 h-8 flex items-center justify-center rounded-xl cursor-not-allowed opacity-40"
                            aria-disabled="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 -960 960 960" fill="#99A1AF">
                                <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/>
                            </svg>
                        </button>
                    @else
                        <a
                            href="{{ $transaksi->previousPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-xl
                                bg-[#F3F4F6]
                                hover:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                hover:text-white transition-all duration-200"
                            aria-label="Halaman sebelumnya"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 -960 960 960" fill="#99A1AF">
                                <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/>
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($transaksi->getUrlRange(1, $transaksi->lastPage()) as $page => $url)
                        @if ($page == $transaksi->currentPage())
                            <div
                                class="w-7 h-7 bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                    text-white flex items-center justify-center rounded-xl font-medium"
                                aria-current="page"
                            >
                                {{ $page }}
                            </div>
                        @else
                            <a
                                href="{{ $url }}"
                                class="w-7 h-7 bg-[#D1D5DC] text-[#111827]
                                    flex items-center justify-center rounded-xl
                                    hover:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                    hover:text-white transition-all duration-150"
                                aria-label="Halaman {{ $page }}"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next Button --}}
                    @if ($transaksi->hasMorePages())
                        <a
                            href="{{ $transaksi->nextPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-xl
                                bg-[#F3F4F6]
                                hover:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                hover:text-white transition-all duration-200"
                            aria-label="Halaman selanjutnya"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 -960 960 960" fill="#99A1AF">
                                <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z"/>
                            </svg>
                        </a>
                    @else
                        <button
                            class="w-8 h-8 flex items-center justify-center rounded-xl cursor-not-allowed opacity-40"
                            aria-disabled="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 -960 960 960" fill="#99A1AF">
                                <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z"/>
                            </svg>
                        </button>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</div>
</div>

@endsection
