@extends('layouts.app')

@section('content')
<div class="w-full bg-[#F9FAFB] border border-[#E5E7EB] pt-10 pb-20 rounded-xl">
    <div class="max-w-5xl mx-auto">
        <!-- Back / Breadcrumb -->
        <div class="py-4 text-[14px] text-gray-500 flex items-center gap-2">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2 text-[14px] text-gray-500">
                    <a href="{{ route('beranda') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                        Beranda
                    </a>
                    <span>/</span>
                    <span class="text-[#111827] font-medium">Keranjang Saya</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row mt-8 gap-10">
            <!-- LIST ITEM -->
            <div class="w-full lg:w-[60%]">
                <!-- Header: Pilih Semua -->
                <div class="flex items-center justify-between w-full">
                    <div class="flex items-center gap-3">
                        <input
                            type="checkbox"
                            id="checkAll"
                            class="appearance-none w-[30px] h-[30px] rounded-xl bg-white border-2 border-[#E5E7EB]
                                   hover:bg-[#F3F4F6]
                                   checked:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                   cursor-pointer transition-colors duration-150"
                        >

                        <p class="font-medium text-sm md:text-base text-[#111827]">
                            Pilih Semua
                        </p>
                        <p class="text-[#99A1AF] font-medium text-sm md:text-base">
                            ({{ count($items) }})
                        </p>
                    </div>
                </div>

                <!-- Card Item -->
                @forelse($items as $item)
                    <div
                        class="flex flex-col md:flex-row items-start md:items-center gap-6 w-full
                               border-2 border-[#E5E7EB] rounded-2xl p-5 mt-6
                               bg-[#F9FAFB] shadow-sm hover:shadow-md hover:-translate-y-1
                               transition-all duration-300"
                    >
                        <!-- Checkbox per item -->
                        <input
                            type="checkbox"
                            class="item-checkbox appearance-none w-7 h-7 rounded-xl bg-white border-2 border-[#E5E7EB]
                                   hover:bg-[#F3F4F6]
                                   checked:bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                   cursor-pointer transition-colors duration-150"
                            data-id="{{ $item->produk->produk_id }}"
                            data-nama="{{ $item->produk->nama_produk }}"
                            data-jumlah="{{ $item->jumlah }}"
                            data-harga="{{ $item->produk->harga }}"
                        >

                        <!-- Gambar -->
                        <img
                            src="{{ asset('storage/produk/' . $item->produk->gambar) }}"
                            class="w-20 h-20 rounded-xl object-contain bg-white"
                            alt="{{ $item->produk->nama_produk }}"
                            loading="lazy"
                        >

                        <!-- Info Produk + Qty -->
                        <div class="flex-1 w-full">
                            <p class="font-medium text-sm md:text-base line-clamp-2 text-[#111827]">
                                {{ $item->produk->nama_produk }}
                            </p>

                            <p class="my-2 text-sm text-[#4B5563]">
                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                            </p>

                            <!-- Form Update Quantity -->
                            <form
                                action="{{ route('keranjang.update',$item->item_keranjang_id) }}"
                                method="POST"
                                class="flex items-center border border-[#E5E7EB] rounded-xl px-3 w-[110px] h-[39px]
                                       bg-white shadow-sm mt-1"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    name="jumlah"
                                    value="{{ $item->jumlah - 1 }}"
                                    class="px-2 text-lg text-gray-500 hover:text-gray-800 transition-colors"
                                >
                                    –
                                </button>

                                <input
                                    type="text"
                                    value="{{ $item->jumlah }}"
                                    class="w-8 text-center font-semibold text-sm bg-transparent"
                                    readonly
                                >

                                <button
                                    type="submit"
                                    name="jumlah"
                                    value="{{ $item->jumlah + 1 }}"
                                    class="px-2 text-lg text-gray-500 hover:text-gray-800 transition-colors"
                                >
                                    +
                                </button>
                            </form>
                        </div>

                        <!-- Hapus -->
                        <form action="{{ route('keranjang.hapus',$item->item_keranjang_id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="cursor-pointer p-1 rounded-full hover:bg-red-50 transition-colors"
                                title="Hapus dari keranjang"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"
                                    class="fill-[#99A1AF] hover:fill-[#EA0000] transition-colors duration-200"
                                >
                                    <path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360Z"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-center text-gray-500 mt-10 text-sm">
                        Keranjang masih kosong.
                    </p>
                @endforelse
            </div>

            <!-- RINGKASAN BELANJA -->
            <div
                class="w-full lg:w-[40%] border-2 border-[#E5E7EB] rounded-2xl p-6 h-fit bg-[#F9FAFB] shadow-sm
                       lg:sticky lg:top-4"
            >
                <h2 class="font-bold text-xl text-[#111827]">
                    Ringkasan Belanja
                </h2>

                <div class="flex justify-between mt-8 mb-4 text-sm md:text-base">
                    <span>Total Harga :</span>
                    <span class="font-semibold" id="totalHarga">
                        Rp. 0
                    </span>
                </div>

                <hr class="my-4 border-[#D1D5DC]">

                <div id="summaryList" class="space-y-3 text-sm text-gray-700 mb-6">
                    <p class="text-gray-400">Pilih produk terlebih dahulu</p>
                </div>

                <!-- Checkout Form -->
                <form action="{{ route('checkout') }}" method="POST" id="checkoutForm">
                    @csrf

                    {{-- Disimpan karena masih dipakai oleh script checkout --}}
                    <input type="hidden" name="total" id="totalInput">
                    <input type="hidden" name="items" id="itemsInput">

                    <div class="mb-4">
                        <label class="font-semibold text-sm text-[#111827]">
                            Metode Pembayaran
                        </label>
                        <div class="relative mt-3">
                            <select
                                name="metode"
                                class="peer w-full appearance-none bg-white px-4 py-2 pr-10 rounded-xl text-sm shadow-sm
                                       border border-[#E5E7EB]
                                       focus:outline-none focus:ring-2 focus:ring-[#0095E6]/50 focus:border-transparent
                                       hover:shadow-md transition-all duration-300 cursor-pointer"
                            >
                                <option value="">Pilih metode</option>
                                <option value="bri">BRI Transfer</option>
                                <option value="dana">DANA</option>
                                <option value="gopay">GOPAY</option>
                            </select>

                            <svg
                                class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#9CA3AF] peer-focus:text-[#0095E6] transition-colors"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-6 inline-flex items-center justify-center gap-2
                               bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                               text-white font-semibold text-sm
                               py-3 rounded-xl shadow-sm
                               hover:shadow-md hover:-translate-y-0.5 active:scale-95
                               transition-all duration-200 cursor-pointer"
                    >
                        Checkout
                    </button>
                </form>
            </div>
        </div>

        <!-- REKOMENDASI PRODUK -->
        <div class="mt-20">
            <p class="text-center font-bold text-xl mb-10 text-[#111827]">
                Rekomendasi
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach ($produk as $p)
                    <div
                        class="block bg-[#F3F4F6] w-full max-w-[220px] rounded-xl shadow p-4 mx-auto
                               hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
                    >
                        <a href="{{ route('detail.produk', $p->slug) }}" class="flex flex-col h-full">
                            <div class="h-28 flex items-center justify-center">
                                <img
                                    src="{{ asset('storage/produk/'.$p->gambar) }}"
                                    class="max-h-28 object-contain rounded-xl"
                                    alt="{{ $p->nama_produk }}"
                                    loading="lazy"
                                />
                            </div>

                            <h3 class="font-semibold text-sm mt-3 line-clamp-2 text-[#111827]">
                                {{ $p->nama_produk }}
                            </h3>

                            <p class="text-xs text-[#45556C] mt-1 line-clamp-3">
                                {{ $p->deskripsi }}
                            </p>

                            <div class="mt-auto pt-3 border-t border-[#D1D5DC] flex items-center justify-between">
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
                                    class="cursor-pointer rounded-full p-1 hover:bg-white/70 transition-colors"
                                    title="Tambah ke keranjang"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24">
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
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Script CheckAll & Checkout (logika tetap sama) -->
<script>
    const checkAll      = document.getElementById('checkAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const summaryList   = document.getElementById('summaryList');
    const totalHargaEl  = document.getElementById('totalHarga');

    function updateSummary() {
        let totalHarga = 0;
        let html = '';

        const checkedItems = document.querySelectorAll('.item-checkbox:checked');

        if (checkedItems.length === 0) {
            summaryList.innerHTML = '<p class="text-gray-400">Pilih produk terlebih dahulu</p>';
            totalHargaEl.textContent = 'Rp. 0';
            return;
        }

        checkedItems.forEach(item => {
            const nama   = item.dataset.nama;
            const jumlah = parseInt(item.dataset.jumlah);
            const harga  = parseInt(item.dataset.harga);

            totalHarga += harga * jumlah;

            html += `
                <div class="flex justify-between">
                    <span>${nama}</span>
                    <span class="font-semibold">${jumlah}x</span>
                </div>
            `;
        });

        summaryList.innerHTML = html;
        totalHargaEl.textContent = 'Rp. ' + totalHarga.toLocaleString('id-ID');
    }

    itemCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSummary);
    });

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            itemCheckboxes.forEach(cb => cb.checked = this.checked);
            updateSummary();
        });
    }

    const checkoutForm = document.getElementById('checkoutForm');
    const totalInput   = document.getElementById('totalInput');
    const itemsInput   = document.getElementById('itemsInput');

    checkoutForm.addEventListener('submit', function (e) {
        const checkedItems = document.querySelectorAll('.item-checkbox:checked');

        if (checkedItems.length === 0) {
            e.preventDefault();
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message: 'Pilih minimal 1 produk terlebih dahulu.', type: 'error' }
            }));
            return;
        }

        let items = [];
        let totalHarga = 0;

        checkedItems.forEach(item => {
            const id     = item.dataset.id;
            const jumlah = parseInt(item.dataset.jumlah);
            const harga  = parseInt(item.dataset.harga);

            totalHarga += harga * jumlah;

            items.push({
                produk_id: id,
                jumlah: jumlah,
                harga: harga
            });
        });

        if (totalInput && itemsInput) {
            totalInput.value = totalHarga;
            itemsInput.value = JSON.stringify(items);
        }
    });
</script>
@endsection
