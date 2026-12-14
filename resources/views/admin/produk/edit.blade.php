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
                Ubah Produk
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi produk yang sudah terdaftar.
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

        <!-- FORM UBAH PRODUK -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6">
                <h2 class="text-[18px] font-semibold text-[#111827] mb-1">
                    Data Produk
                </h2>
                <p class="text-xs text-gray-500 mb-5">
                    Ubah informasi produk sesuai kebutuhan. Perubahan akan berdampak pada katalog pelanggan.
                </p>

                <form
                    action="{{ route('produk.update', $produk->produk_id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    <!-- Kode & Nama -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Kode Produk
                            </label>
                            <input
                                type="text"
                                name="produk_id"
                                value="{{ old('produk_id', $produk->produk_id) }}"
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
                                value="{{ old('nama_produk', $produk->nama_produk) }}"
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
                                <option value="" disabled>
                                    Pilih Kategori
                                </option>
                                @foreach($kategori as $k)
                                    <option
                                        value="{{ $k->kategori_id }}"
                                        @selected(old('kategori_id', $produk->kategori_id) == $k->kategori_id)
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
                                <option value="" disabled>
                                    Pilih Cabang
                                </option>
                                @foreach($cabang as $c)
                                    <option
                                        value="{{ $c->cabang_id }}"
                                        @selected(old('cabang_id', $produk->cabang_id) == $c->cabang_id)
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
                        >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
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
                                value="{{ old('harga', $produk->harga) }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: 1500000"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Stok
                            </label>
                            <input
                                type="number"
                                name="stok"
                                value="{{ old('stok', $produk->stok) }}"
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
                            Upload gambar baru jika ingin mengganti gambar saat ini.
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

                        <x-button type="submit" class="text-white inline-flex items-center gap-2">
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PREVIEW GAMBAR / INFO SINGKAT -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6 flex flex-col items-center gap-4">
                <h3 class="text-sm font-semibold text-[#111827] w-full">
                    Preview Produk
                </h3>

                <div class="w-full border border-dashed border-[#E5E7EB] rounded-2xl bg-[#F9FAFB] flex items-center justify-center p-4">
                    @if($produk->gambar)
                        <img
                            src="{{ asset('storage/produk/'.$produk->gambar) }}"
                            alt="Gambar Produk"
                            class="max-h-40 rounded-xl object-contain"
                        >
                    @else
                        <p class="text-xs text-gray-400 text-center px-4">
                            Belum ada gambar produk. Upload gambar untuk tampilan yang lebih menarik di katalog.
                        </p>
                    @endif
                </div>

                <div class="w-full text-xs text-gray-600 space-y-1">
                    <p>
                        <span class="font-semibold text-gray-700">Nama:</span>
                        {{ $produk->nama_produk }}
                    </p>
                    <p>
                        <span class="font-semibold text-gray-700">Kategori:</span>
                        {{ $produk->kategori->nama_kategori ?? '-' }}
                    </p>
                    <p>
                        <span class="font-semibold text-gray-700">Harga:</span>
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>
                    <p>
                        <span class="font-semibold text-gray-700">Stok:</span>
                        {{ $produk->stok }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
