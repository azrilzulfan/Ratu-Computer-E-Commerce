@extends('layouts.admin')

@section('content')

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
                Daftar Produk
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data produk, stok, dan informasi katalog.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 justify-end">
            <a href="{{ route('produk.create') }}">
                <x-button class="text-[14px] md:text-[15px] text-white inline-flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" height="22" viewBox="0 -960 960 960" width="22" fill="#FFFFFF">
                        <path d="M444-444H240v-72h204v-204h72v204h204v72H516v204h-72v-204Z"/>
                    </svg>
                    <span>Tambah Produk</span>
                </x-button>
            </a>

            <a href="{{ route('produk.export') }}">
                <x-button class="text-[14px] md:text-[15px] text-white inline-flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#FFFFFF">
                        <path d="M202-65l-56-57 118-118h-90v-80h226v226h-80v-89L202-65Zm278-15v-80h240v-440H520v-200H240v400h-80v-400q0-33 23.5-56.5T240-880h320l240 240v480q0 33-23.5 56.5T720-80H480Z"/>
                    </svg>
                    <span>Export Excel</span>
                </x-button>
            </a>

            <a
                href="{{ route('produk.export.pdf', request()->query()) }}"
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
        <form method="GET" action="{{ route('produk.index') }}" class="w-full md:w-[320px]">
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
                    placeholder="Cari produk / kode / deskripsi"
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
                class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-xl
                       border border-[#D1D5DC] py-2 z-50 text-sm"
            >
                <a href="?sort_by=created_at&sort_dir=asc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Terlama
                </a>
                <a href="?sort_by=created_at&sort_dir=desc"
                   class="block px-4 py-2 hover:bg-gray-50">
                    Terbaru
                </a>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" x-data="sortingTable">
                <thead class="border-b border-[#E4E7EC] bg-[#F9FAFB]">
                    <tr class="text-left text-[12px] md:text-[13px] text-[#6B7280] uppercase tracking-wide">

                        <th class="p-3 min-w-20 cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('produk_id'))"
                                class="flex items-center gap-2"
                            >
                                <span>Kode</span>
                                <span x-text="sortIcon('produk_id')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-40 cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('nama_produk'))"
                                class="flex items-center gap-2"
                            >
                                <span>Nama Produk</span>
                                <span x-text="sortIcon('nama_produk')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('kategori_id'))"
                                class="flex items-center gap-2"
                            >
                                <span>Kategori</span>
                                <span x-text="sortIcon('kategori_id')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('cabang_id'))"
                                class="flex items-center gap-2"
                            >
                                <span>Cabang</span>
                                <span x-text="sortIcon('cabang_id')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[220px] cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('deskripsi'))"
                                class="flex items-center gap-2"
                            >
                                <span>Deskripsi</span>
                                <span x-text="sortIcon('deskripsi')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[120px] cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('harga'))"
                                class="flex items-center gap-2"
                            >
                                <span>Harga</span>
                                <span x-text="sortIcon('harga')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-20 cursor-pointer">
                            <a
                                :href="makeUrl(nextSort('stok'))"
                                class="flex items-center gap-2"
                            >
                                <span>Stok</span>
                                <span x-text="sortIcon('stok')" class="text-[#0095E6] text-xs"></span>
                            </a>
                        </th>

                        <th class="p-3 min-w-[90px]">
                            <span class="flex items-center gap-2">Gambar</span>
                        </th>

                        <th class="p-3 min-w-20 text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="text-[13px] md:text-[14px] text-[#111827]">
                    @if ($produk->isEmpty())
                        <tr>
                            <td colspan="9" class="text-center p-6 text-gray-500 text-sm">
                                Tidak ada data produk.
                            </td>
                        </tr>
                    @else
                        @foreach ($produk as $item)
                            <tr class="border-b border-[#F3F4F6] hover:bg-[#F9FAFB] transition">
                                <td class="p-3 align-top font-medium text-[#374151]">
                                    {{ $item->produk_id }}
                                </td>
                                <td class="p-3 align-top">
                                    <p class="font-semibold text-[#111827] line-clamp-2">
                                        {{ $item->nama_produk }}
                                    </p>
                                </td>
                                <td class="p-3 align-top">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[11px] font-medium text-[#1D4ED8]">
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                </td>
                                <td class="p-3 align-top">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[11px] font-medium text-[#047857]">
                                        {{ $item->cabang->nama_cabang }}
                                    </span>
                                </td>
                                <td class="p-3 align-top">
                                    <p class="text-[12px] md:text-[13px] text-[#6B7280] line-clamp-3">
                                        {{ $item->deskripsi }}
                                    </p>
                                </td>
                                <td class="p-3 align-top whitespace-nowrap font-semibold text-[#111827]">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td class="p-3 align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#F3F4F6] text-[12px] font-semibold text-[#111827]">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td class="p-3 align-top">
                                    <div class="w-[52px] h-[52px] rounded-xl bg-[#F3F4F6] flex items-center justify-center overflow-hidden">
                                        <img
                                            src="{{ asset('storage/produk/'.$item->gambar) }}"
                                            alt="{{ $item->nama_produk }}"
                                            class="w-full h-full object-contain"
                                        >
                                    </div>
                                </td>

                                {{-- AKSI + MODAL HAPUS --}}
                                <td
                                    class="p-3 align-top text-center relative"
                                    x-data="{ open: false, showConfirm: false }"
                                >
                                    <button
                                        type="button"
                                        @click="open = !open"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full hover:bg-gray-100 transition cursor-pointer"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" height="20"
                                             viewBox="0 -960 960 960" width="20" fill="#4B5563">
                                            <path d="M480-160q-33 0-56.5-23.5T400-240q0-33
                                                    23.5-56.5T480-320q33 0 56.5 23.5T560-240q0
                                                    33-23.5 56.5T480-160Zm0-240q-33 0-56.5-23.5T400-480q0-33
                                                    23.5-56.5T480-560q33 0 56.5 23.5T560-480q0
                                                    33-23.5 56.5T480-400Zm0-240q-33 0-56.5-23.5T400-720q0-33
                                                    23.5-56.5T480-800q33 0 56.5 23.5T560-720q0
                                                    33-23.5 56.5T480-640Z"/>
                                        </svg>
                                    </button>

                                    <div
                                        x-show="open"
                                        x-transition
                                        @click.outside="open = false"
                                        class="absolute right-0 mt-2 w-40 bg-white shadow-lg rounded-xl border border-[#D1D5DC] py-2 z-40 text-sm text-left"
                                    >
                                        <a
                                            href="{{ route('produk.edit', $item->produk_id) }}"
                                            class="w-full px-4 py-2 hover:bg-[#F3F4F6] inline-flex items-center gap-2"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#0095E6">
                                                <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h357l-80 80H200v560h560v-278l80-80v358q0 33-23.5 56.5T760-120H200Zm280-360ZM360-360v-170l367-367q12-12 27-18t30-6q16 0 30.5 6t26.5 18l56 57q11 12 17 26.5t6 29.5q0 15-5.5 29.5T897-728L530-360H360Zm481-424-56-56 56 56ZM440-440h56l232-232-28-28-29-28-231 231v57Zm260-260-29-28 29 28 28 28-28-28Z"/>
                                            </svg>
                                            <span class="text-[#0095E6] font-medium">Ubah</span>
                                        </a>

                                        <form
                                            action="{{ route('produk.destroy', $item->produk_id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            x-ref="deleteForm"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="button"
                                                @click="showConfirm = true; open = false"
                                                class="w-full px-4 py-2 hover:bg-[#F3F4F6] inline-flex items-center gap-2 text-[#EA0000] cursor-pointer"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#EA0000">
                                                    <path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360Z"/>
                                                </svg>
                                                <span class="font-medium">Hapus</span>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Modal Konfirmasi Hapus -->
                                    <template x-if="showConfirm">
                                        <div
                                            x-cloak
                                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
                                        >
                                            <div
                                                class="bg-white rounded-2xl shadow-2xl w-[90%] max-w-sm p-5"
                                            >
                                                <div class="flex items-start gap-3">
                                                    <div>
                                                        <h3 class="flex items-center justify-center gap-3 text-sm font-semibold text-[#111827]">
                                                            <div class="mt-1 w-9 h-9 rounded-full bg-rose-50 flex items-center justify-center">
                                                                <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#DC2626">
                                                                    <path d="M480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q125 0 212.5-87.5T780-480q0-125-87.5-212.5T480-780q-125 0-212.5 87.5T180-480q0 125 87.5 212.5T480-160Zm0-120q17 0 28.5-11.5T520-320v-200q0-17-11.5-28.5T480-560q-17 0-28.5 11.5T440-520v200q0 17 11.5 28.5T480-280Zm0 120q17 0 28.5-11.5T520-200q0-17-11.5-28.5T480-240q-17 0-28.5 11.5T440-200q0 17 11.5 28.5T480-160Z"/>
                                                                </svg>
                                                            </div>
                                                            Hapus produk ini?
                                                        </h3>
                                                        <p class="mt-1 text-xs text-[#6B7280]">
                                                            Tindakan ini tidak dapat dibatalkan. Produk dan datanya akan dihapus dari sistem.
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
                                                        @click="$refs.deleteForm.submit()"
                                                        class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 active:scale-[0.98] transition"
                                                    >
                                                        Hapus Produk
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- PAGINATION (LIST VIEW) -->
        @if ($produk->lastPage() > 1)
            <div class="px-4 py-4 border-t border-[#E5E7EB] flex justify-center">
                <nav
                    class="flex items-center gap-3 bg-[#F3F4F6] px-4 py-2 rounded-xl shadow-sm text-xs"
                    aria-label="Navigasi halaman"
                >
                    {{-- Prev Button --}}
                    @if ($produk->onFirstPage())
                        <button
                            class="w-8 h-8 flex items-center justify-center rounded-xl cursor-not-allowed opacity-40"
                            aria-disabled="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#99A1AF">
                                <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/>
                            </svg>
                        </button>
                    @else
                        <a
                            href="{{ $produk->previousPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-xl
                                bg-[#F3F4F6]
                                hover:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                hover:text-white transition-all duration-200"
                            aria-label="Halaman sebelumnya"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#99A1AF">
                                <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/>
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($produk->getUrlRange(1, $produk->lastPage()) as $page => $url)
                        @if ($page == $produk->currentPage())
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
                    @if ($produk->hasMorePages())
                        <a
                            href="{{ $produk->nextPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-xl
                                bg-[#F3F4F6]
                                hover:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                hover:text-white transition-all duration-200"
                            aria-label="Halaman selanjutnya"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#99A1AF">
                                <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z"/>
                            </svg>
                        </a>
                    @else
                        <button
                            class="w-8 h-8 flex items-center justify-center rounded-xl cursor-not-allowed opacity-40"
                            aria-disabled="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#99A1AF">
                                <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z"/>
                            </svg>
                        </button>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</div>

@endsection
