@extends('layouts.app')

@section('content')
<div
    x-data="{ show: false }"
    x-init="show = true"
    x-cloak
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="flex gap-6 items-start"
>
    <!-- SIDEBAR FILTER -->
    <div class="w-1/4">
        <aside
            class="bg-[#F3F4F6] shadow rounded-xl p-5 h-fit sticky top-4 transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5"
            x-data="{ showAll: false }"
        >
            <div class="flex items-center justify-between mb-1">
                <h1 class="font-bold text-xl text-[#111827]">
                    Filter
                </h1>

                {{-- indication kecil jika filter aktif --}}
                @if(!empty($selectedKategori) || $selectedSort)
                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-white text-[#0095E6] border border-[#DBEAFE]">
                        Aktif
                    </span>
                @endif
            </div>

            <hr class="my-4 border-[#D1D5DC]">

            <h2 class="font-medium text-base mb-4 text-[#111827]">
                Kategori
            </h2>

            <form
                x-data
                @change="$el.submit()"
                action="{{ route('katalog') }}"
                method="GET"
                class="space-y-4"
            >
                {{-- pertahankan keyword search dari navbar jika ada --}}
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <!-- FILTER KATEGORI -->
                <ul class="space-y-3 text-sm">
                    @foreach ($kategori as $index => $k)
                        <li
                            class="flex items-center space-x-2"
                            x-show="showAll || {{ $index }} < 6"
                            x-transition.opacity.duration.150ms
                        >
                            <label class="flex items-center space-x-2 cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    name="kategori[]"
                                    value="{{ $k->kategori_id }}"
                                    class="appearance-none w-4 h-4 rounded-md bg-white border border-[#D1D5DC]
                                           hover:bg-[#E5E7EB]
                                           checked:border-transparent
                                           checked:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                           cursor-pointer transition-colors duration-150
                                           outline-none focus-visible:ring-2 focus-visible:ring-[#0095E6]/40"
                                    @checked(in_array($k->kategori_id, $selectedKategori))
                                >
                                <span class="text-[#374151] hover:text-[#111827] transition-colors duration-150">
                                    {{ $k->nama_kategori }}
                                </span>
                            </label>
                        </li>
                    @endforeach
                </ul>

                @if(count($kategori) > 6)
                    <button
                        type="button"
                        class="mt-2 inline-flex items-center gap-1 text-[#0095E6] text-xs font-medium cursor-pointer select-none hover:opacity-80 transition-opacity"
                        @click="showAll = !showAll"
                    >
                        <span x-text="showAll ? 'Sembunyikan' : 'Lihat selengkapnya'"></span>
                        <i
                            class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                            :class="showAll ? 'rotate-180' : 'rotate-0'"
                        ></i>
                    </button>
                @endif

                <hr class="my-4 border-[#D1D5DC]">

                <!-- SORTING -->
                <h3 class="font-medium text-base mt-2 mb-2 text-[#111827]">
                    Urutkan
                </h3>

                <div class="relative">
                    <select
                        name="sort"
                        class="peer w-full appearance-none bg-white px-4 py-2 pr-10 rounded-xl text-sm shadow-sm
                               border border-[#E5E7EB]
                               focus:outline-none focus:ring-2 focus:ring-[#0095E6]/50 focus:border-transparent
                               hover:shadow-md transition-all duration-300 cursor-pointer"
                    >
                        <option value="">Terbaru</option>
                        <option value="low"  @selected($selectedSort == 'low')>Harga Terendah</option>
                        <option value="high" @selected($selectedSort == 'high')>Harga Tertinggi</option>
                    </select>

                    <svg
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#9CA3AF] peer-focus:text-[#0095E6] transition-colors"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </form>
        </aside>
    </div>

    <!-- PRODUK LIST -->
    <div class="w-3/4">
        <section class="flex-1">
            {{-- HEADER KATALOG (jumlah item + info filter/search) --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="space-y-1">
                    <h2 class="text-lg font-semibold text-[#111827]">
                        Katalog Produk
                    </h2>
                    <p class="text-xs text-[#6B7280]">
                        Menampilkan
                        <span class="font-semibold text-[#111827]">
                            {{ $produk->total() }}
                        </span>
                        produk
                        @if(request('search'))
                            untuk kata kunci
                            <span class="px-2 py-0.5 rounded-full bg-[#E5E7EB] text-[11px]">
                                “{{ request('search') }}”
                            </span>
                        @endif
                    </p>
                </div>

                @if(!empty($selectedKategori) || $selectedSort || request('search'))
                    <a
                        href="{{ route('katalog') }}"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-medium
                               bg-white border border-[#E5E7EB]
                               hover:bg-[#F3F4F6] hover:border-[#D1D5DC]
                               transition-all duration-200 cursor-pointer"
                    >
                        <i class="fa-solid fa-rotate-left text-[11px]"></i>
                        Reset filter
                    </a>
                @endif
            </div>

            @if($produk->count() > 0)
                <!-- GRID PRODUK -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($produk as $p)
                        <div
                            class="bg-[#F3F4F6] rounded-xl shadow p-4 flex flex-col h-[250px]
                                   transition-all duration-300
                                   hover:shadow-lg hover:-translate-y-1"
                        >
                            <!-- link ke detail (hanya area gambar + text) -->
                            <a
                                href="{{ route('detail.produk', $p->slug) }}"
                                class="flex-1 flex flex-col"
                            >
                                <div class="h-[100px] flex items-center justify-center">
                                    <img
                                        src="{{ asset('storage/produk/'.$p->gambar) }}"
                                        class="max-h-[90px] object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.03]"
                                        alt="{{ $p->nama_produk }}"
                                        loading="lazy"
                                    />
                                </div>

                                <h3 class="font-semibold text-sm mt-3 line-clamp-1 text-[#111827]">
                                    {{ $p->nama_produk }}
                                </h3>

                                <p class="text-xs text-[#45556C] mt-1 line-clamp-2">
                                    {{ $p->deskripsi }}
                                </p>
                            </a>

                            <!-- harga + tombol keranjang -->
                            <div class="mt-auto pt-3 border-t border-[#D1D5DC] flex items-center justify-between">
                                <p class="font-semibold text-sm text-[#111827]">
                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </p>

                                <button
                                    type="button"
                                    x-data="{ loading: false }"
                                    @click.stop="
                                        loading = true;
                                        // di sini bisa diganti dengan AJAX add-to-cart sungguhan
                                        window.dispatchEvent(new CustomEvent('toast', {
                                            detail: { message: 'Produk ditambahkan ke keranjang.', type: 'success' }
                                        }));
                                        setTimeout(() => loading = false, 400);
                                    "
                                    class="cursor-pointer rounded-full p-1 bg-white/60 hover:bg-white transition-colors
                                           border border-transparent hover:border-[#E5E7EB]
                                           flex items-center justify-center"
                                    :class="{ 'opacity-70 pointer-events-none': loading }"
                                    title="Tambah ke keranjang"
                                >
                                    <template x-if="!loading">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            height="22px"
                                            viewBox="0 -960 960 960"
                                            width="22px"
                                            aria-hidden="true"
                                        >
                                            <defs>
                                                <linearGradient id="cartGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                                    <stop offset="0%" stop-color="#0095E6"/>
                                                    <stop offset="50%" stop-color="#6F4E79"/>
                                                    <stop offset="100%" stop-color="#EA0000"/>
                                                </linearGradient>
                                            </defs>
                                            <path
                                                d="M280-80q-33 0-56.5-23.5T200-160q0-33 23.5-56.5T280-240q33 0 56.5 23.5T360-160q0 33-23.5 56.5T280-80Zm400 0q-33 0-56.5-23.5T600-160q0-33 23.5-56.5T680-240q33 0 56.5 23.5T760-160q0 33-23.5 56.5T680-80ZM246-720l96 200h280l110-200H246Zm-38-80h590q23 0 35 20.5t1 41.5L692-482q-11 20-29.5 31T622-440H324l-44 80h480v80H280q-45 0-68-39.5t-2-78.5l54-98-144-304H40v-80h130l38 80Zm134 280h280-280Z"
                                                fill="url(#cartGradient)"
                                            />
                                        </svg>
                                    </template>

                                    <template x-if="loading">
                                        <svg
                                            class="animate-spin"
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="18"
                                            height="18"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="#6B7280"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <circle cx="12" cy="12" r="10" class="opacity-30" />
                                            <path d="M12 2a10 10 0 0 1 10 10" />
                                        </svg>
                                    </template>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- PAGINATION -->
                @if ($produk->lastPage() > 1)
                    <div class="flex justify-center mt-8">
                        <nav
                            class="flex items-center gap-3 bg-[#F3F4F6] px-4 py-2 rounded-xl shadow-sm text-xs"
                            aria-label="Navigasi halaman katalog"
                        >
                            <!-- Prev Button -->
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

                            <!-- Page Numbers -->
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

                            <!-- Next Button -->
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

            @else
                <!-- PRODUK TIDAK DITEMUKAN -->
                <div
                    class="flex flex-col items-center justify-center py-20 text-center text-gray-500"
                    x-data
                    x-init="$nextTick(() => window.scrollTo({ top: 0, behavior: 'smooth' }))"
                >
                    <div class="w-14 h-14 rounded-full bg-[#F3F4F6] flex items-center justify-center mb-4">
                        <i class="fa-regular fa-face-frown text-2xl text-[#9CA3AF]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-[#111827] mb-1">
                        Produk tidak ditemukan
                    </h3>
                    <p class="text-sm text-[#6B7280] max-w-md mb-4">
                        Coba ubah kata kunci pencarian, hapus beberapa filter, atau lihat semua produk.
                    </p>
                    <a
                        href="{{ route('katalog') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium
                               bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                               text-white shadow-sm hover:shadow-md hover:-translate-y-0.5
                               transition-all duration-200"
                    >
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        Reset pencarian
                    </a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
