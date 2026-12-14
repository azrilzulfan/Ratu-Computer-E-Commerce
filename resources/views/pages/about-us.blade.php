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
    class="min-h-[60vh] bg-[#F9FAFB] border border-[#E5E7EB] pt-10 pb-20 rounded-xl"
>
    <div class="max-w-5xl mx-auto flex flex-col gap-10">
        <!-- Hero About -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center pt-4">
            <!-- Text Column -->
            <div class="space-y-5">
                <h2 class="text-3xl md:text-4xl font-semibold text-[#111827] leading-tight">
                    Tentang
                    <span class="bg-clip-text text-transparent bg-linear-to-r from-[#0095E6] via-[#6F4E79] to-[#EA0000]">
                        Ratu Computer
                    </span>
                </h2>

                <p class="text-xs md:text-sm uppercase tracking-[0.15em] text-[#9CA3AF] font-medium">
                    Toko komputer & aksesoris terpercaya
                </p>

                <p class="text-base md:text-lg text-[#4B5563] leading-relaxed">
                    <span class="font-semibold">Ratu Computer</span> adalah toko komputer terpercaya yang menyediakan
                    berbagai kebutuhan teknologi mulai dari laptop, PC, aksesoris, hingga jasa service.
                </p>

                <p class="text-sm md:text-base text-[#6B7280] leading-relaxed">
                    Kami berkomitmen memberikan produk berkualitas dengan harga terbaik, serta pelayanan yang profesional
                    dan ramah kepada setiap pelanggan. Dengan pengalaman bertahun-tahun, Ratu Computer hadir sebagai
                    solusi terbaik untuk kebutuhan teknologi Anda — dari keperluan rumahan, kantor, hingga bisnis skala besar.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('katalog') }}" class="inline-block">
                        <x-button class="text-white">
                            Belanja sekarang
                        </x-button>
                    </a>

                    <div class="flex items-center gap-3 text-xs md:text-sm text-[#6B7280]">
                        <div class="w-8 h-8 rounded-full bg-[#EFF6FF] flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#0095E6">
                                <path d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/>
                            </svg>
                        </div>
                        <span>
                            Butuh bantuan memilih produk?
                            <span class="font-medium text-[#111827]">Tim kami siap membantu.</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Logo / Visual Column -->
            <div class="flex justify-center md:justify-end">
                <div class="relative">
                    <div class="absolute -inset-4 bg-linear-to-tr from-[#0095E6]/10 via-[#6F4E79]/10 to-[#EA0000]/10 blur-2xl rounded-3xl"></div>

                    <div class="relative bg-white border border-[#E5E7EB] rounded-3xl shadow-md px-8 py-6 flex flex-col items-center gap-4">
                        <img
                            src="{{ asset('img/logoratu.png') }}"
                            alt="Logo Ratu Computer"
                            class="w-40 md:w-52 object-contain"
                            loading="lazy"
                        >

                        <p class="text-[11px] md:text-xs uppercase tracking-[0.2em] text-[#9CA3AF] text-center">
                            Sejak 2012 melayani kebutuhan teknologi Anda
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Highlight Section -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-6">
            <div
                class="bg-white border border-[#E5E7EB] rounded-2xl p-5 shadow-sm
                       hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
            >
                <div class="w-9 h-9 rounded-xl bg-[#EFF6FF] flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="#0095E6">
                        <path d="M12 2L3 6v6c0 5 3.8 9.7 9 10 5.2-.3 9-5 9-10V6l-9-4zm0 2.2L18.3 7 12 9.8 5.7 7 12 4.2zM5 9.3l7 3.1 7-3.1V12c0 4-2.9 7.7-7 8-4.1-.3-7-4-7-8V9.3z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-1">
                    Produk Terjamin
                </h3>
                <p class="text-sm text-[#6B7280] leading-relaxed">
                    Setiap produk yang kami jual melalui proses cek kualitas agar pelanggan merasa aman dan puas.
                </p>
            </div>

            <div
                class="bg-white border border-[#E5E7EB] rounded-2xl p-5 shadow-sm
                       hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
            >
                <div class="w-9 h-9 rounded-xl bg-[#FEF3C7] flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="#EA0000">
                        <path d="M12 2a9.99 9.99 0 00-10 10 9.99 9.99 0 0010 10 9.99 9.99 0 0010-10A9.99 9.99 0 0012 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-1">
                    Service Profesional
                </h3>
                <p class="text-sm text-[#6B7280] leading-relaxed">
                    Tim teknisi berpengalaman siap membantu perbaikan dan perawatan perangkat Anda dengan standar terbaik.
                </p>
            </div>

            <div
                class="bg-white border border-[#E5E7EB] rounded-2xl p-5 shadow-sm
                       hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
            >
                <div class="w-9 h-9 rounded-xl bg-[#ECFEFF] flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="#6F4E79">
                        <path d="M17 3H7a2 2 0 00-2 2v14l7-3 7 3V5a2 2 0 00-2-2z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-[#111827] mb-1">
                    Konsultasi Jujur
                </h3>
                <p class="text-sm text-[#6B7280] leading-relaxed">
                    Kami membantu memilih produk sesuai kebutuhan &amp; budget, bukan sekadar menjual barang.
                </p>
            </div>
        </section>
    </div>
</div>
@endsection
