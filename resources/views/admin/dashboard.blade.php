@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div
    x-data="{ show: false }"
    x-init="show = true"
    x-cloak
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="space-y-8"
>

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-[#111827]">
                Dashboard
            </h1>
        </div>
    </div>

    <!-- TOP STATS -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- Card Produk -->
        <div class="bg-[#0095E6] text-white p-6 rounded-2xl shadow-md flex justify-between items-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div>
                <p class="text-sm text-white/80">Total Produk</p>
                <h3 class="mt-2 text-3xl font-semibold leading-tight">
                    {{ $jumlahProduk }}
                </h3>
                <p class="mt-1 text-xs text-white/75">
                    Kelola produk di menu <span class="font-semibold">Produk</span>.
                </p>
            </div>
            <div class="opacity-80">
                <svg xmlns="http://www.w3.org/2000/svg" height="70" viewBox="0 -960 960 960" width="70" fill="#FFFFFF">
                    <path d="M40-120v-80h880v80H40Zm120-120q-33 0-56.5-23.5T80-320v-440q0-33 23.5-56.5T160-840h640q33 0 56.5 23.5T880-760v440q0 33-23.5 56.5T800-240H160Zm0-80h640v-440H160v440Zm0 0v-440 440Z"/>
                </svg>
            </div>
        </div>

        <!-- Card Transaksi (Pesanan) -->
        <div class="bg-[#EA0000] text-white p-6 rounded-2xl shadow-md flex justify-between items-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div>
                <p class="text-sm text-white/80">Total Pesanan</p>
                <h3 class="mt-2 text-3xl font-semibold leading-tight">
                    {{ $jumlahTransaksi }}
                </h3>
                <p class="mt-1 text-xs text-white/75">
                    Termasuk pesanan menunggu pembayaran &amp; diproses.
                </p>
            </div>
            <div class="opacity-80">
                <svg xmlns="http://www.w3.org/2000/svg" height="70" viewBox="0 -960 960 960" width="70" fill="#FFFFFF">
                    <path d="M160-160v-516L82-846l72-34 94 202h464l94-202 72 34-78 170v516H160Zm240-280h160q17 0 28.5-11.5T600-480q0-17-11.5-28.5T560-520H400q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM240-240h480v-358H240v358Zm0 0v-358 358Z"/>
                </svg>
            </div>
        </div>

        <!-- Card Pelanggan -->
        <div class="bg-white p-6 rounded-2xl shadow-md flex justify-between items-center border border-[#E5E7EB] hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div>
                <p class="text-sm text-gray-500">Total Pelanggan</p>
                <h3 class="mt-2 text-3xl font-semibold leading-tight text-gray-900">
                    {{ $jumlahPelanggan ?? '-' }}
                </h3>
                <p class="mt-1 text-xs text-gray-500">
                    Jumlah akun pelanggan yang terdaftar.
                </p>
            </div>
            <div class="text-blue-500/80">
                <svg xmlns="http://www.w3.org/2000/svg" height="64" viewBox="0 -960 960 960" width="64" fill="currentColor">
                    <path d="M480-480q-75 0-127.5-52.5T300-660q0-75 52.5-127.5T480-840q75 0 127.5 52.5T660-660q0 75-52.5 127.5T480-480Zm0 80q88 0 174.5 42T840-240v80H120v-80q75-54 161.5-97T480-400Z"/>
                </svg>
            </div>
        </div>

        <!-- Card Pendapatan -->
        <div class="bg-white p-6 rounded-2xl shadow-md flex justify-between items-center border border-[#E5E7EB] hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div>
                <p class="text-sm text-gray-500">Total Pendapatan (Paid)</p>
                <h3 class="mt-2 text-2xl font-semibold leading-tight text-emerald-600">
                    Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                </h3>
                <p class="mt-1 text-xs text-gray-500">
                    Akumulasi dari transaksi dengan status <span class="font-semibold">paid</span>.
                </p>
            </div>
            <div class="text-emerald-500/80">
                <svg xmlns="http://www.w3.org/2000/svg" height="64" viewBox="0 -960 960 960" width="64" fill="currentColor">
                    <path d="M480-120q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q71 0 134 24.5T732-784l-58 58q-39-28-83.5-43T480-784q-125 0-212.5 87.5T180-480q0 125 87.5 212.5T480-180q53 0 101-18t88-52l58 58q-51 47-116 73.5T480-120Zm40-160v-80q39-5 64.5-29.5T610-440h-80q-7 20-22.5 30.5T480-399q-29 0-49.5-15T402-455q-5-15-5-25t5-25q8-24 28.5-39.5T480-560q23 0 38.5 7T545-530q15 15 23 34.5t8 45.5h80q-2-56-35-98t-83-56v-80h-80v80q-53 11-87 49t-43 91q-4 17-4 34t4 34q11 53 45 90.5T440-360v80h80Z"/>
                </svg>
            </div>
        </div>

    </div>

    <!-- ROW: Status Pesanan & Status Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Box Status Pesanan -->
        <div class="bg-white rounded-2xl shadow-md p-6 border border-[#E5E7EB]">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pesanan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-100 flex flex-col gap-1">
                    <span class="text-xs font-semibold text-yellow-600 uppercase tracking-wide">
                        Menunggu Pembayaran
                    </span>
                    <span class="text-2xl font-bold text-yellow-700">
                        {{ $countMenungguPembayaran ?? 0 }}
                    </span>
                    <span class="text-[11px] text-yellow-700/80">
                        Pesanan sudah dibuat tetapi belum ada pembayaran.
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 flex flex-col gap-1">
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wide">
                        Diproses
                    </span>
                    <span class="text-2xl font-bold text-blue-700">
                        {{ $countDiproses ?? 0 }}
                    </span>
                    <span class="text-[11px] text-blue-700/80">
                        Pesanan sedang diproses / disiapkan.
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-green-50 border border-green-100 flex flex-col gap-1">
                    <span class="text-xs font-semibold text-green-600 uppercase tracking-wide">
                        Selesai
                    </span>
                    <span class="text-2xl font-bold text-green-700">
                        {{ $countSelesai ?? 0 }}
                    </span>
                    <span class="text-[11px] text-green-700/80">
                        Pesanan selesai.
                    </span>
                </div>
            </div>

            <p class="mt-4 text-[11px] text-gray-500">
                Status pesanan diambil dari kolom <code>status_pesanan</code> pada tabel <code>pesanan</code>.
            </p>
        </div>

        <!-- Chart Status Transaksi -->
        <div class="bg-white rounded-2xl shadow-md p-6 border border-[#E5E7EB]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Status Transaksi</h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Berdasarkan kolom <code>status</code> pada tabel <code>transaksi</code>.
                    </p>
                </div>
            </div>

            <div class="relative h-64">
                <canvas id="statusChart"></canvas>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2 text-xs">
                <div class="flex flex-col items-start">
                    <span class="inline-flex items-center gap-1">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <span class="font-semibold text-gray-700">Paid</span>
                    </span>
                    <span class="mt-1 text-gray-500">
                        {{ $countPaid ?? 0 }} transaksi
                    </span>
                </div>
                <div class="flex flex-col items-start">
                    <span class="inline-flex items-center gap-1">
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="font-semibold text-gray-700">Pending</span>
                    </span>
                    <span class="mt-1 text-gray-500">
                        {{ $countPending ?? 0 }} transaksi
                    </span>
                </div>
                <div class="flex flex-col items-start">
                    <span class="inline-flex items-center gap-1">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span class="font-semibold text-gray-700">Menunggu Konfirmasi</span>
                    </span>
                    <span class="mt-1 text-gray-500">
                        {{ $countKonfirmasi ?? 0 }} transaksi
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL TRANSAKSI TERBARU -->
    <div class="mt-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Transaksi Terbaru</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Menampilkan beberapa pesanan terakhir dari pelanggan.
                </p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-md border border-[#E5E7EB] overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="text-gray-500 text-xs uppercase tracking-wide bg-gray-50">
                        <th class="py-3 px-3 rounded-l-xl">Pelanggan</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Total Harga</th>
                        <th class="py-3 px-3 text-center">Status Pesanan</th>
                        <th class="py-3 px-3 text-center rounded-r-xl">Status Transaksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @forelse($transaksiTerbaru as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Pelanggan -->
                            <td class="py-3 px-3 align-top">
                                <div class="flex flex-col">
                                    <span class="px-3 py-1.5 bg-gray-100 rounded-lg inline-flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[10px] font-semibold">
                                            {{ strtoupper(substr($item->pelanggan->user->nama ?? 'P', 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-gray-800 text-sm">
                                            {{ $item->pelanggan->user->nama ?? '-' }}
                                        </span>
                                    </span>
                                    <span class="mt-1 text-xs text-gray-500">
                                        {{ $item->pelanggan->email ?? $item->pelanggan->user->email ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Tanggal -->
                            <td class="py-3 px-3 align-top text-sm whitespace-nowrap">
                                {{ optional($item->created_at)->format('d M Y') ?? '-' }}
                                <div class="text-xs text-gray-400">
                                    {{ optional($item->created_at)->format('H:i') ?? '' }} WIB
                                </div>
                            </td>

                            <!-- Total -->
                            <td class="py-3 px-3 align-top font-semibold text-sm text-gray-900 whitespace-nowrap">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <!-- Status Pesanan -->
                            <td class="py-3 px-3 align-top text-center">
                                @if($item->status_pesanan === 'menunggu_pembayaran')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-1.5"></span>
                                        Menunggu Pembayaran
                                    </span>
                                @elseif($item->status_pesanan === 'diproses')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 mr-1.5"></span>
                                        Diproses
                                    </span>
                                @elseif($item->status_pesanan === 'selesai')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-gray-400 mr-1.5"></span>
                                        -
                                    </span>
                                @endif
                            </td>

                            <!-- Status Transaksi -->
                            <td class="py-3 px-3 align-top text-center">
                                @php $status = $item->transaksi->status ?? null; @endphp

                                @if($status === 'paid')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Paid
                                    </span>
                                @elseif($status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span>
                                        Pending
                                    </span>
                                @elseif($status === 'menunggu_konfirmasi')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-rose-500 mr-1.5"></span>
                                        Menunggu Konfirmasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-gray-400 mr-1.5"></span>
                                        -
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500 text-sm">
                                Belum ada transaksi terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js untuk donut status transaksi -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusLabels = @json($statusLabels ?? ['Paid', 'Pending', 'Menunggu Konfirmasi']);
        const statusData   = @json($statusData ?? [($countPaid ?? 0), ($countPending ?? 0), ($countKonfirmasi ?? 0)]);

        const statusCtx = document.getElementById('statusChart');
        if (statusCtx && statusData.length) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['oklch(69.6% 0.17 162.48)', 'oklch(76.9% 0.188 70.08)', 'oklch(64.5% 0.246 16.439)'],
                        borderColor: '#FFFFFF',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '72%'
                }
            });
        }
    });
</script>

@endsection
