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
    class="space-y-14"
>

    <!-- Hero Banner -->
    <section class="mt-4">
        <div class="overflow-hidden rounded-lg shadow-lg">
            <img
                src="{{ asset('img/hero banner.png') }}"
                alt="Promo Cyber Monday Ratu Computer"
                class="w-full h-100 object-fit-contain transition-transform duration-500 hover:scale-[1.02]"
            />
        </div>
    </section>

    <!-- Kategori -->
    <section
        x-data="{
            page: 0,
            perPage: 6,
            totalPages: Math.ceil({{ $kategori->count() }} / 6),
            next() { if (this.page < this.totalPages - 1) this.page++ },
            prev() { if (this.page > 0) this.page-- }
        }"
        class="mt-4"
    >
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-lg">Kategori</h2>
        </div>

        <div class="overflow-hidden w-full">
            <!-- Slider -->
            <div
                class="flex"
                style="transition: transform 0.5s ease;"
                :style="`transform: translateX(-${page * 100}%);`"
            >
                @for ($batch = 0; $batch < ceil($kategori->count() / 6); $batch++)
                    <div class="w-full shrink-0">
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
                            @foreach ($kategori->slice($batch * 6, 6) as $k)
                                <div class="flex flex-col items-center text-center">
                                    <a
                                        href="{{ route('katalog', ['kategori' => [$k->kategori_id]]) }}"
                                        class="group block"
                                    >
                                        <div
                                            class="bg-[#F3F4F6] w-[150px] h-[150px] p-6 rounded-xl shadow-sm text-center flex items-center justify-center transition-all duration-300 group-hover:shadow-lg group-hover:-translate-y-1"
                                        >
                                            @if (!empty($kategoriGambar[$k->kategori_id]))
                                                <img
                                                    src="{{ asset('storage/produk/' . $kategoriGambar[$k->kategori_id]) }}"
                                                    class="mx-auto h-full object-cover rounded-xl"
                                                    alt="{{ $k->nama_kategori }}"
                                                />
                                            @else
                                                <img
                                                    src="/icons/default.png"
                                                    class="mx-auto opacity-40 h-full object-cover"
                                                    alt="{{ $k->nama_kategori }}"
                                                />
                                            @endif
                                        </div>
                                    </a>
                                    <p class="text-sm font-semibold mt-2 line-clamp-1">
                                        {{ $k->nama_kategori }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- DOT Indicator -->
        <div class="flex justify-center gap-3 my-6" x-show="totalPages > 1">
            <template x-for="i in totalPages" :key="i">
                <button
                    type="button"
                    @click="page = i - 1"
                    class="rounded-full shadow transition-all duration-300 cursor-pointer"
                    :class="page === i - 1
                        ? 'w-10 h-5 bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]'
                        : 'w-5 h-5 bg-[#D1D5DC]'"
                ></button>
            </template>
        </div>
    </section>

    <!-- Rekomendasi -->
    <section class="mt-4">
        <h2 class="font-semibold text-lg mb-4">Rekomendasi</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($produk as $p)
                <a href="{{ route('detail.produk', $p->slug) }}" class="group block">
                    <div
                        class="bg-[#F3F4F6] rounded-xl shadow-sm p-4 flex flex-col h-[300px] transition-all duration-300 group-hover:shadow-lg group-hover:-translate-y-1"
                    >
                        <div class="flex items-center justify-center h-[180px]">
                            <img
                                src="{{ asset('storage/produk/'.$p->gambar) }}"
                                class="max-h-40 object-contain rounded-xl transition-transform duration-300 group-hover:scale-[1.03]"
                                alt="{{ $p->nama_produk }}"
                            />
                        </div>

                        <h3 class="font-semibold text-sm mt-2 line-clamp-1">
                            {{ $p->nama_produk }}
                        </h3>

                        <p class="text-xs text-[#45556C] mt-1 line-clamp-2">
                            {{ $p->deskripsi }}
                        </p>

                        <div class="mt-auto border-t border-[#D1D5DC] flex items-center justify-between pt-3">
                            <p class="font-semibold text-sm">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </p>

                            <button
                                type="button"
                                class="cursor-pointer rounded-full p-1 hover:bg-white/70 transition-colors"
                                title="Tambah ke keranjang"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px">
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
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

</div>

@endsection
