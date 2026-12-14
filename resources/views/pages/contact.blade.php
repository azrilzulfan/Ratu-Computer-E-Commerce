@extends('layouts.app')

@section('content')

<!-- Wrapper Animasi -->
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
    <div class="max-w-5xl mx-auto flex flex-col gap-12">
        <!-- TITLE -->
        <h2 class="text-3xl md:text-4xl font-semibold text-[#111827] pt-2">
            Kontak
        </h2>

        <!-- CONTENT GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- LEFT COLUMN -->
            <div class="space-y-5">
                <!-- SUBTITLE -->
                <h3 class="text-xl font-semibold text-[#111827]">
                    Hubungi kami
                </h3>

                <!-- Description -->
                <p class="text-[#6B7280] leading-relaxed text-sm md:text-base">
                    Jika Anda memiliki pertanyaan, membutuhkan bantuan, atau ingin berkonsultasi
                    mengenai produk dan layanan kami, jangan ragu untuk menghubungi Ratu Computer.
                    Tim kami siap membantu Anda dengan cepat dan ramah.
                </p>

                <!-- SOCIAL ICONS -->
                <div class="flex items-center gap-4 text-2xl text-[#4B5563] mt-3">
                    <a
                        href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full border border-[#E5E7EB]
                               hover:border-[#0095E6] hover:text-[#0095E6] hover:bg-[#EFF6FF]
                               transition-all duration-200"
                        aria-label="Instagram"
                    >
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a
                        href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full border border-[#E5E7EB]
                               hover:border-[#0095E6] hover:text-[#0095E6] hover:bg-[#EFF6FF]
                               transition-all duration-200"
                        aria-label="Facebook"
                    >
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div>
                <div
                    class="bg-white border border-[#E5E7EB] rounded-2xl shadow-sm p-6 space-y-6
                           hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
                >
                    <!-- PHONE -->
                    <a
                        href="tel:081234567890"
                        class="flex items-center gap-4 group"
                    >
                        <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#EFF6FF] text-[#0095E6] text-lg">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-[#6B7280]">No Telepon</span>
                            <span class="font-semibold text-[#111827] text-sm md:text-base group-hover:text-[#0095E6] transition-colors">
                                0812 3456 7890
                            </span>
                        </div>
                    </a>

                    <!-- EMAIL -->
                    <a
                        href="mailto:ratucomputer@gmail.com"
                        class="flex items-center gap-4 group"
                    >
                        <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#FFF7ED] text-[#EA580C] text-lg">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-[#6B7280]">Email</span>
                            <span class="font-semibold text-[#111827] text-sm md:text-base group-hover:text-[#EA580C] transition-colors">
                                ratucomputer@gmail.com
                            </span>
                        </div>
                    </a>

                    <!-- LOCATION -->
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#ECFDF5] text-[#059669] text-lg">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <span class="block text-xs text-[#6B7280]">Alamat</span>
                            <span class="font-semibold text-[#111827] text-sm md:text-base">
                                Serang, Banten, Indonesia
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAP -->
        <div
            class="w-full h-[350px] rounded-2xl overflow-hidden shadow-md border border-[#E5E7EB]
                   hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200"
        >
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15873.344840810156!2d106.14368145!3d-6.11326445!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e420d4361e38933%3A0xc3485749f7e8a94b!2sSerang%2C%20Banten!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </div>
</div>

@endsection
