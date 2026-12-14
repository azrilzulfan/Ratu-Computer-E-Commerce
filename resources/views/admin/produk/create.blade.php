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
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-[#111827]">
                Tambah Produk
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Isi detail produk baru untuk ditampilkan pada katalog.
            </p>
        </div>

        <a
            href="{{ route('produk.index') }}"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-[#D1D5DC] bg-white text-sm font-medium text-[#111827]
                   hover:border-[#0095E6] hover:text-[#0095E6] hover:bg-[#F3F4F6] transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="currentColor">
                <path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- ALERT ERROR / SUCCESS -->
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <!-- FORM TAMBAH PRODUK -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6">
                <h2 class="text-[18px] font-semibold text-[#111827] mb-1">
                    Detail Produk
                </h2>
                <p class="text-xs text-gray-500 mb-5">
                    Lengkapi informasi berikut untuk menambahkan produk baru.
                </p>

                <form
                    action="{{ route('produk.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf

                    <!-- Kode & Nama -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Kode Produk
                            </label>
                            <input
                                type="text"
                                name="produk_id"
                                value="{{ old('produk_id') }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: P01"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Nama Produk
                            </label>
                            <input
                                type="text"
                                name="nama_produk"
                                value="{{ old('nama_produk') }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: AMD Ryzen 5 5600"
                                required
                            >
                        </div>
                    </div>

                    <!-- Kategori & Cabang -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Kategori
                            </label>
                            <select
                                name="kategori_id"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                required
                            >
                                <option value="" disabled {{ old('kategori_id') ? '' : 'selected' }}>
                                    Pilih Kategori
                                </option>
                                @foreach($kategori as $k)
                                    <option
                                        value="{{ $k->kategori_id }}"
                                        @selected(old('kategori_id') == $k->kategori_id)
                                    >
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Cabang
                            </label>
                            <select
                                name="cabang_id"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                required
                            >
                                <option value="" disabled {{ old('cabang_id') ? '' : 'selected' }}>
                                    Pilih Cabang
                                </option>
                                @foreach($cabang as $c)
                                    <option
                                        value="{{ $c->cabang_id }}"
                                        @selected(old('cabang_id') == $c->cabang_id)
                                    >
                                        {{ $c->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-xs font-medium text-[#4B5563] mb-1">
                            Deskripsi
                        </label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                   focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                            placeholder="Tuliskan deskripsi produk"
                        >{{ old('deskripsi') }}</textarea>
                    </div>

                    <!-- Harga & Stok -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Harga
                            </label>
                            <input
                                type="number"
                                name="harga"
                                value="{{ old('harga') }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: 1500000.00"
                                required
                            >
                            <p class="mt-1 text-[11px] text-gray-400">
                                Masukkan tanpa titik / koma, sistem akan memformat otomatis.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Stok
                            </label>
                            <input
                                type="number"
                                name="stok"
                                value="{{ old('stok') }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: 10"
                                required
                            >
                        </div>
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-xs font-medium text-[#4B5563] mb-1">
                            Gambar Produk
                        </label>
                        <input
                            type="file"
                            name="gambar"
                            accept="image/*"
                            class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                   focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                        >
                        <p class="text-[11px] text-gray-400 mt-1">
                            Format yang didukung: JPG, JPEG, PNG.
                        </p>
                    </div>

                    <!-- ACTION -->
                    <div class="pt-2 flex justify-end gap-3">
                        <a href="{{ route('produk.index') }}">
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-xl bg-white text-[#111827] text-sm font-semibold px-4 py-2.5
                                       border border-[#D1D5DC] hover:border-[#0095E6] hover:text-[#0095E6] transition cursor-pointer"
                            >
                                Batal
                            </button>
                        </a>

                        <x-button
                            type="submit"
                            class="text-white inline-flex items-center gap-2"
                        >
                            Simpan Produk
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        <!-- IMPORT EXCEL -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6">
                <h2 class="text-[16px] font-semibold text-[#111827] mb-1">
                    Import Produk
                </h2>
                <p class="text-xs text-gray-500 mb-4">
                    Tambahkan banyak produk sekaligus menggunakan file Excel.
                </p>

                <form
                    action="{{ route('produk.import') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-3"
                >
                    @csrf

                    <label
                        class="flex items-center gap-2 bg-[#F9FAFB] border border-[#D1D5DC] rounded-xl px-4 py-2 cursor-pointer
                               hover:border-[#0095E6] hover:bg-white transition-colors text-sm text-[#111827]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#0095E6">
                            <path d="M480-336H288v-72h192v-192h72v192h192v72H552v192h-72v-192Z"/>
                        </svg>
                        <span>Pilih file Excel</span>
                        <input type="file" name="file" class="hidden" required>
                    </label>

                    <x-button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 text-white w-full"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#FFFFFF">
                            <path d="M444-444H240v-72h204v-204h72v204h204v72H516v204h-72v-204Z"/>
                        </svg>
                        <span>Import</span>
                    </x-button>
                </form>

                <p class="text-[11px] text-gray-500 mt-3 leading-relaxed">
                    Pastikan file Excel memiliki header:
                    <code class="bg-[#F3F4F6] px-1.5 py-0.5 rounded text-[10px]">
                        produk_id, nama_produk, kategori_id, cabang_id, deskripsi, harga, stok
                    </code>
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
