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
>
    <!-- PATH DETAIL -->
    <div class="max-w-5xl mx-auto py-4 text-[14px] text-gray-500 flex items-center gap-2">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2 text-[14px] text-gray-500">
                <a href="{{ route('beranda') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                    Beranda
                </a>
                <span>/</span>
                <a href="{{ route('katalog', ['kategori' => [$produk->kategori_id]]) }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                    {{ $produk->kategori->nama_kategori }}
                </a>
                <span>/</span>
                <span class="text-[#111827] font-medium">{{ $produk->nama_produk }}</span>
            </div>
        </div>
    </div>

    <!-- MAIN DETAIL -->
    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- GAMBAR PRODUK -->
        <div class="bg-[#E5E7EB] rounded-xl p-6 flex justify-center">
            <div class="overflow-hidden rounded-xl max-h-[420px] flex items-center justify-center w-full">
                <img
                    src="{{ asset('storage/produk/'.$produk->gambar) }}"
                    class="w-full object-contain rounded-xl transition-transform duration-500 hover:scale-[1.03]"
                    alt="{{ $produk->nama_produk }}"
                    loading="lazy"
                >
            </div>
        </div>

        <!-- INFO PRODUK -->
        <div class="flex flex-col">
            <!-- LABEL KATEGORI + STOK -->
            <div class="mb-3 flex flex-wrap items-center gap-2">
                <a href="{{ route('katalog', ['kategori' => [$produk->kategori_id]]) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-[#EFF6FF] text-[11px] font-semibold text-[#1D4ED8]">
                    {{ $produk->kategori->nama_kategori }}
                </a>

                <span class="inline-flex items-center px-3 py-1 text-[11px] bg-sky-100 text-sky-700 rounded-full font-semibold">
                    {{ $produk->cabang->nama_cabang }}
                </span>

                @if($produk->stok > 0)
                    <span class="inline-flex items-center px-3 py-1 text-[11px] bg-green-100 text-green-700 rounded-full font-semibold">
                        Ready • Stok: {{ $produk->stok }}
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 text-[11px] bg-red-100 text-red-700 rounded-full font-semibold">
                        Habis
                    </span>
                @endif
            </div>

            <!-- JUDUL + COPY + GOOGLE SEARCH -->
            <div
                x-data="{
                    title: @js($produk->nama_produk),
                    copied: false,
                    copy() {
                        navigator.clipboard.writeText(this.title);
                        this.copied = true;
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: 'Produk disalin ke clipboard.', type: 'success' }
                        }));
                        setTimeout(() => this.copied = false, 1500);
                    }
                }"
                class="mb-3 space-y-1"
            >
                <div class="flex items-start gap-2">
                    <h1
                        class="flex-1 text-[22px] md:text-[26px] font-semibold leading-snug wrap-break-word text-[#111827]"
                        x-text="title"
                    ></h1>

                    <div class="flex items-center gap-1 shrink-0">
                        <!-- COPY -->
                        <button
                            type="button"
                            class="w-7 h-7 flex items-center justify-center rounded-md border border-[#D1D5DC] bg-white text-[#4B5563]
                                   hover:bg-[#F3F4F6] hover:border-[#0095E6] transition-colors duration-150"
                            @click="copy()"
                            title="Salin produk"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="w-4 h-4" fill="currentColor" aria-hidden="true">
                                <path d="M6 2a2 2 0 0 0-2 2v9h2V4h6V2H6Z"/>
                                <path d="M8 5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H8Zm0 2h7v9H8V7Z"/>
                            </svg>
                        </button>

                        <!-- GOOGLE SEARCH -->
                        <a
                            :href="'https://www.google.com/search?q=' + encodeURIComponent(title)"
                            target="_blank"
                            class="w-7 h-7 flex items-center justify-center rounded-md border border-[#D1D5DC] bg-white text-[#111827]
                                   hover:bg-[#F3F4F6] hover:border-[#EA0000] transition-colors duration-150 text-[12px] font-bold"
                            title="Cari di Google"
                        >
                            G
                        </a>
                    </div>
                </div>

                <p
                    x-show="copied"
                    x-transition
                    class="text-[11px] text-green-600"
                >
                    Produk disalin ke clipboard
                </p>
            </div>

            <!-- HARGA -->
            <p class="text-[22px] font-bold text-[#005BBB] mb-1">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <!-- DETAIL PRODUK -->
            <div x-data="{ openDetail: true }" class="border border-[#E5E7EB] rounded-xl mt-8 p-4 bg-white">
                <button
                    type="button"
                    class="w-full flex items-center justify-between cursor-pointer"
                    @click="openDetail = !openDetail"
                >
                    <p class="font-semibold text-[16px] text-[#111827]">Detail</p>
                    <svg
                        xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"
                        fill="#FFFFFF"
                        class="bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000] rounded-lg transition-transform duration-300"
                        :class="openDetail ? 'rotate-180' : 'rotate-0'"
                        aria-hidden="true"
                    >
                        <path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/>
                    </svg>
                </button>

                <div
                    x-show="openDetail"
                    x-transition
                    class="mt-2 text-[14px] text-gray-700 space-y-1"
                >
                    <p>Nama Produk: <span class="font-medium">{{ $produk->nama_produk }}</span></p>
                    <p>Kategori: <span class="font-medium">{{ $produk->kategori->nama_kategori }}</span></p>
                    <p>Harga: <span class="font-medium">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span></p>
                </div>
            </div>

            <!-- DESKRIPSI PRODUK -->
            <div x-data="{ openDesc: true }" class="border border-[#E5E7EB] rounded-xl mt-4 p-4 bg-white">
                <button
                    type="button"
                    class="w-full flex items-center justify-between cursor-pointer"
                    @click="openDesc = !openDesc"
                >
                    <p class="font-semibold text-[16px] text-[#111827]">Deskripsi</p>
                    <svg
                        xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"
                        fill="#FFFFFF"
                        class="bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000] rounded-lg transition-transform duration-300"
                        :class="openDesc ? 'rotate-180' : 'rotate-0'"
                        aria-hidden="true"
                    >
                        <path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/>
                    </svg>
                </button>

                <div
                    x-show="openDesc"
                    x-transition
                    class="mt-2 text-[14px] text-gray-700 leading-relaxed"
                >
                    {{ $produk->deskripsi }}
                </div>
            </div>

            <!-- KUANTITAS + KERANJANG -->
            <div
                class="flex flex-wrap items-center gap-4 mt-8"
                x-data="{
                    qty: 1,
                    max: {{ max($produk->stok, 0) }},
                    inc() {
                        if (this.max > 0 && this.qty >= this.max) {
                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: { message: 'Jumlah melebihi stok tersedia.', type: 'error' }
                            }));
                            return;
                        }
                        this.qty++;
                    },
                    dec() {
                        if (this.qty > 1) this.qty--;
                    }
                }"
            >
                <!-- BOX KUANTITAS -->
                <div class="inline-flex items-center justify-between border border-[#E5E7EB] rounded-2xl px-4 h-[50px] bg-white shadow-sm">
                    <button
                        type="button"
                        class="px-2 text-lg text-gray-500 hover:text-gray-800 transition-colors"
                        @click="dec()"
                    >
                        –
                    </button>

                    <span
                        class="w-6 text-center font-semibold text-gray-800 select-none"
                        x-text="qty"
                    ></span>

                    <button
                        type="button"
                        class="px-2 text-lg text-gray-500 hover:text-gray-800 transition-colors disabled:opacity-40"
                        @click="inc()"
                        :disabled="max <= 0"
                    >
                        +
                    </button>
                </div>

                <!-- BUTTON KERANJANG -->
                <form action="{{ route('keranjang.tambah', $produk->produk_id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="jumlah" x-model="qty">

                    <button
                        type="submit"
                        {{ $produk->stok <= 0 ? 'disabled' : '' }}
                        class="inline-flex items-center justify-center gap-2
                               bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                               text-white font-medium text-sm
                               px-5 h-[50px] rounded-2xl shadow-sm
                               hover:shadow-md hover:-translate-y-0.5 active:scale-95
                               transition-all duration-200
                               disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 -960 960 960" width="20" fill="#FFFFFF" aria-hidden="true">
                            <path d="M280-80q-33 0-56.5-23.5T200-160q0-33 23.5-56.5T280-240q33 0 56.5 23.5T360-160q0 33-23.5 56.5T280-80Zm400 0q-33 0-56.5-23.5T600-160q0-33 23.5-56.5T680-240q33 0 56.5 23.5T760-160q0 33-23.5 56.5T680-80ZM246-720l96 200h280l110-200H246Zm-38-80h590q23 0 35 20.5t1 41.5L692-482q-11 20-29.5 31T622-440H324l-44 80h480v80H280q-45 0-68-39.5t-2-78.5l54-98-144-304H40v-80h130l38 80Zm134 280h280-280Z"/>
                        </svg>
                        <span>Keranjang</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- RATING & REVIEW -->
    <div class="max-w-5xl flex flex-col md:flex-row mx-auto justify-between mt-20 gap-12">
        <!-- LEFT SUMMARY -->
        <div class="w-full md:w-1/3">
            <h2 class="text-[20px] font-bold mb-4 text-[#111827]">Rating & Reviews</h2>

            <p class="text-[42px] md:text-[48px] font-bold leading-none text-[#111827]">
                {{ number_format($rataRating, 1) }}
                <span class="text-[16px] text-gray-500">/ 5</span>
            </p>

            <p class="text-[14px] text-gray-500 mt-1">
                {{ $ulasan->count() }} ulasan
            </p>

            <!-- FORM ULASAN -->
            @auth
                @if($bolehUlasan)
                    <form action="{{ route('ulasan.store') }}" method="POST" class="mt-6">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->produk_id }}">

                        <div class="rate flex gap-1 mb-2">
                            <input type="radio" id="star5" name="rating" value="5" />
                            <label for="star5">★</label>

                            <input type="radio" id="star4" name="rating" value="4" />
                            <label for="star4">★</label>

                            <input type="radio" id="star3" name="rating" value="3" />
                            <label for="star3">★</label>

                            <input type="radio" id="star2" name="rating" value="2" />
                            <label for="star2">★</label>

                            <input type="radio" id="star1" name="rating" value="1" required />
                            <label for="star1">★</label>
                        </div>

                        <textarea
                            name="komentar"
                            class="border border-[#E5E7EB] w-full rounded-xl p-3 text-sm mt-1
                                   focus:outline-none focus:ring-2 focus:ring-[#0095E6]/50 focus:border-transparent
                                   bg-white"
                            placeholder="Tulis ulasan kamu..."
                            required
                        ></textarea>

                        <button
                            type="submit"
                            class="mt-3 inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-medium
                                   bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                   text-white shadow-sm hover:shadow-md hover:-translate-y-0.5
                                   transition-all duration-200"
                        >
                            Kirim Ulasan
                        </button>
                    </form>

                    <style>
                        .rate {
                            direction: rtl;
                            display: flex;
                            justify-content: flex-start;
                        }
                        .rate input {
                            display: none;
                        }
                        .rate label {
                            font-size: 28px;
                            color: #d1d5db;
                            cursor: pointer;
                            transition: color 0.2s ease;
                        }
                        .rate input:checked ~ label,
                        .rate label:hover,
                        .rate label:hover ~ label {
                            color: #facc15;
                        }
                    </style>
                @else
                    <p class="mt-6 text-sm text-red-600">
                        Hanya pembeli yang dapat memberi ulasan.
                    </p>
                @endif
            @endauth
        </div>

        <!-- RIGHT REVIEW SLIDER -->
        <div
            class="w-full md:w-2/3"
            x-data="{
                index: 0,
                total: {{ $ulasan->count() }},
                next() { if (this.index < this.total - 1) this.index++ },
                prev() { if (this.index > 0) this.index-- }
            }"
        >
            <div class="overflow-hidden mb-4 border border-[#E5E7EB] rounded-xl bg-white">
                <div
                    class="flex transition-transform duration-500 ease-out"
                    :style="`transform: translateX(-${index * 100}%);`"
                >
                    @forelse ($ulasan as $item)
                        <div class="min-w-full px-4 py-4">
                            <div class="rounded-lg">
                                <div class="flex justify-between text-gray-500 text-[12px]">
                                    <span class="text-black font-medium">
                                        {{ $item->pelanggan->user->nama }}
                                        @auth
                                            @if(auth()->user()->pelanggan_id == $item->pelanggan_id)
                                                <span class="ml-2 text-green-500 text-[11px] font-semibold">
                                                    ✔ Verified Buyer
                                                </span>
                                            @endif
                                        @endauth
                                    </span>

                                    <span>
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                    </span>
                                </div>

                                <p class="mt-2 text-[14px] text-gray-700 leading-relaxed">
                                    {{ $item->komentar }}
                                </p>

                                <div class="mt-2 text-[14px]">
                                    <span class="text-yellow-400">
                                        {!! str_repeat('★', $item->rating) !!}
                                    </span>
                                    <span class="text-gray-300">
                                        {!! str_repeat('★', 5 - $item->rating) !!}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="min-w-full px-4 py-6">
                            <p class="text-gray-500 text-sm">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if($ulasan->count() > 1)
                <div class="flex items-center justify-center gap-3">
                    <button
                        type="button"
                        @click="prev"
                        class="w-9 h-9 flex items-center justify-center
                               bg-white border border-[#D1D5DC] rounded-full shadow-sm
                               hover:bg-gray-100 transition-colors duration-150 disabled:opacity-40"
                        :disabled="index === 0"
                        aria-label="Ulasan sebelumnya"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <polyline points="15 18 9 12 15 6"/>
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="next"
                        class="w-9 h-9 flex items-center justify-center
                               bg-white border border-[#D1D5DC] rounded-full shadow-sm
                               hover:bg-gray-100 transition-colors duration-150 disabled:opacity-40"
                        :disabled="index === total - 1"
                        aria-label="Ulasan selanjutnya"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- PILIHAN LAINNYA -->
    <div class="max-w-5xl mx-auto mt-20">
        <p class="font-bold text-xl mb-6 text-[#111827]">Pilihan Lainnya</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($produkLain as $p)
                <div
                    class="bg-[#F3F4F6] rounded-xl shadow-sm p-4 flex flex-col h-[260px]
                           transition-all duration-300 hover:shadow-lg hover:-translate-y-1"
                >
                    <a href="{{ route('detail.produk', $p->slug) }}" class="flex-1 flex flex-col">
                        <div class="flex items-center justify-center h-[120px]">
                            <img
                                src="{{ asset('storage/produk/'.$p->gambar) }}"
                                class="w-24 max-h-[100px] mx-auto rounded-xl object-contain transition-transform duration-300 group-hover:scale-[1.03]"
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

                    <div class="mt-auto border-t border-[#D1D5DC] flex items-center justify-between pt-3">
                        <p class="font-semibold text-sm text-[#111827]">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </p>
                        <button
                            type="button"
                            x-data
                            @click="
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: { message: 'Produk ditambahkan ke keranjang.', type: 'success' }
                                }))
                            "
                            class="cursor-pointer rounded-full p-1 bg-white/60 hover:bg-white transition-colors
                                   border border-transparent hover:border-[#E5E7EB]
                                   flex items-center justify-center"
                            title="Tambah ke keranjang"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" height="22" viewBox="0 -960 960 960" width="22" aria-hidden="true">
                                <defs>
                                    <linearGradient id="cartGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#0095E6"/>
                                        <stop offset="50%" stop-color="#6F4E79"/>
                                        <stop offset="100%" stop-color="#EA0000"/>
                                    </linearGradient>
                                </defs>
                                <path d="M280-80q-33 0-56.5-23.5T200-160q0-33 23.5-56.5T280-240q33 0 56.5 23.5T360-160q0 33-23.5 56.5T280-80Zm400 0q-33 0-56.5-23.5T600-160q0-33 23.5-56.5T680-240q33 0 56.5 23.5T760-160q0 33-23.5 56.5T680-80ZM246-720l96 200h280l110-200H246Zm-38-80h590q23 0 35 20.5t1 41.5L692-482q-11 20-29.5 31T622-440H324l-44 80h480v80H280q-45 0-68-39.5t-2-78.5l54-98-144-304H40v-80h130l38 80Zm134 280h280-280Z" fill="url(#cartGradient)"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
