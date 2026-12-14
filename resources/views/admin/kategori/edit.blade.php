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
                Ubah Kategori Produk
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi kategori produk yang sudah terdaftar.
            </p>
        </div>

        <a
            href="{{ route('kategori.index') }}"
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

        <!-- FORM UBAH KATEGORI -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6">
                <h2 class="text-[18px] font-semibold text-[#111827] mb-1">
                    Data Kategori
                </h2>
                <p class="text-xs text-gray-500 mb-5">
                    Ubah informasi kategori sesuai kebutuhan. Perubahan akan berdampak pada pengelompokan produk di katalog.
                </p>

                <form
                    action="{{ route('kategori.update', $kategoriItem->kategori_id) }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    <!-- Kode & Nama -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Kode Kategori
                            </label>
                            <input
                                type="text"
                                name="kategori_id"
                                value="{{ old('kategori_id', $kategoriItem->kategori_id) }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: K01"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#4B5563] mb-1">
                                Nama Kategori
                            </label>
                            <input
                                type="text"
                                name="nama_kategori"
                                value="{{ old('nama_kategori', $kategoriItem->nama_kategori) }}"
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Contoh: Prosesor"
                                required
                            >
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
                            placeholder="Tuliskan deskripsi kategori (opsional)"
                        >{{ old('deskripsi', $kategoriItem->deskripsi) }}</textarea>
                    </div>

                    <!-- ACTION -->
                    <div class="pt-2 flex justify-end gap-3">
                        <a href="{{ route('kategori.index') }}">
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

        <!-- PREVIEW KATEGORI -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md border border-[#E5E7EB] p-6 flex flex-col gap-4">
                <h3 class="text-sm font-semibold text-[#111827] w-full">
                    Preview Kategori
                </h3>

                <div class="w-full border border-dashed border-[#E5E7EB] rounded-2xl bg-[#F9FAFB] p-4 text-xs text-gray-600 space-y-2">
                    <p>
                        <span class="font-semibold text-gray-700">Kode:</span>
                        {{ $kategoriItem->kategori_id }}
                    </p>
                    <p>
                        <span class="font-semibold text-gray-700">Nama:</span>
                        {{ $kategoriItem->nama_kategori }}
                    </p>
                    <p>
                        <span class="font-semibold text-gray-700">Deskripsi:</span>
                        {{ $kategoriItem->deskripsi ?: '-' }}
                    </p>
                    <p class="text-[11px] text-gray-400 mt-2">
                        Preview ini akan membantu memastikan kategori tampil sesuai keinginan sebelum disimpan.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
