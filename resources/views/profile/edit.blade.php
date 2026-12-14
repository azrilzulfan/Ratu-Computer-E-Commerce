@extends('layouts.app')

@section('content')

<div
    class="w-full max-w-5xl mx-auto mt-10 mb-16"
    x-data="{ show: false }"
    x-init="show = true"
    x-cloak
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
>
    <!-- Judul & Breadcrumb -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2 text-[14px] text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:underline hover:text-[#0095E6] transition-colors">
                Beranda
            </a>
            <span>/</span>
            <span class="text-[#111827] font-medium">Profil Saya</span>
        </div>
    </div>

    <!-- Alert -->
    @if (session('success'))
        <div
            x-data="{ visible: true }"
            x-show="visible"
            x-transition
            class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 flex items-start gap-3"
        >
            <div class="mt-0.5">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 18a8 8 0 118-8 8.009 8.009 0 01-8 8zm-1-5l-3-3 1.4-1.4L9 10.2l3.6-3.6L14 8l-5 5z"/>
                </svg>
            </div>
            <div class="flex-1">
                {{ session('success') }}
            </div>
            <button
                type="button"
                class="text-xs text-green-700 hover:text-green-900"
                @click="visible = false"
            >
                Tutup
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div
            x-data="{ visible: true }"
            x-show="visible"
            x-transition
            class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex gap-3"
        >
            <div class="mt-0.5">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 2a8 8 0 108 8 8.009 8.009 0 00-8-8zm1 11H9v-2h2zm0-4H9V5h2z"/>
                </svg>
            </div>
            <div class="flex-1">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button
                type="button"
                class="text-xs text-red-700 hover:text-red-900"
                @click="visible = false"
            >
                Tutup
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Card: Info Singkat + Tombol Pesanan -->
        <div class="lg:col-span-1">
            <div class="bg-[#F3F4F6] rounded-2xl p-6 shadow-sm h-full flex flex-col justify-between border border-[#E5E7EB]">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000] flex items-center justify-center text-white text-lg font-semibold">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Akun</p>
                            <p class="text-[15px] font-semibold text-[#111827]">
                                {{ $user->nama }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 text-xs text-gray-600">
                        @if($pelanggan)
                            <p>
                                <span class="font-semibold text-gray-700">No. Telepon:</span>
                                {{ $pelanggan->no_telepon }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-6 space-y-3">
                    <a
                        href="{{ route('pesanan.pelanggan') }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl
                               bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                               text-white text-sm font-semibold px-4 py-2.5 shadow-sm
                               hover:opacity-95 hover:shadow-md active:scale-[0.98]
                               transition cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18" fill="#FFFFFF">
                            <path d="M240-160q-33 0-56.5-23.5T160-240v-480q0-33 23.5-56.5T240-800h280l200 200v360q0 33-23.5 56.5T640-160H240Zm280-440v-160H240v480h400v-320H520Z"/>
                        </svg>
                        <span>Pesanan Saya</span>
                    </a>

                    <a
                        href="{{ route('keranjang.index') }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl
                               bg-white text-[#111827] text-sm font-semibold px-4 py-2.5
                               border border-[#D1D5DC] hover:border-[#0095E6] hover:text-[#0095E6]
                               hover:shadow-sm transition cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 -960 960 960" width="18">
                            <defs>
                                <linearGradient id="cartGradientProfile" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="#0095E6"/>
                                    <stop offset="50%" stop-color="#6F4E79"/>
                                    <stop offset="100%" stop-color="#EA0000"/>
                                </linearGradient>
                            </defs>
                            <path
                                d="M280-80q-33 0-56.5-23.5T200-160q0-33 23.5-56.5T280-240q33 0 56.5 23.5T360-160q0 33-23.5 56.5T280-80Zm400 0q-33 0-56.5-23.5T600-160q0-33 23.5-56.5T680-240q33 0 56.5 23.5T760-160q0 33-23.5 56.5T680-80ZM246-720l96 200h280l110-200H246Zm-38-80h590q23 0 35 20.5t1 41.5L692-482q-11 20-29.5 31T622-440H324l-44 80h480v80H280q-45 0-68-39.5t-2-78.5l54-98-144-304H40v-80h130l38 80Zm134 280h280-280Z"
                                fill="url(#cartGradientProfile)"
                            />
                        </svg>
                        <span>Lihat Keranjang</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card: Data Profil -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Form Profil -->
            <div class="bg-[#F9FAFB] rounded-2xl p-6 shadow-sm border border-[#E5E7EB]">
                <h2 class="text-[18px] font-semibold mb-1 text-[#111827]">
                    Data Profil
                </h2>
                <p class="text-xs text-gray-500 mb-4">
                    Ubah informasi dasar akun Anda.
                </p>

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nama -->
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-[#4B5563]">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama', $user->nama) }}"
                                required
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Nama lengkap"
                            >
                        </div>

                        <!-- Email -->
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-[#4B5563]">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="nama@email.com"
                            >
                        </div>
                    </div>

                    <!-- No Telepon -->
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-[#4B5563]">No. Telepon</label>
                        <input
                            type="tel"
                            name="no_telepon"
                            value="{{ old('no_telepon', optional($pelanggan)->no_telepon) }}"
                            required
                            class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                   focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                            placeholder="08xxxxxxxxxx"
                        >
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-linear-to-b from-[#0095E6] via-[#6F4E79] to-[#EA0000]
                                   text-white text-sm font-semibold px-4 py-2.5 shadow-sm hover:opacity-95 hover:shadow-md
                                   active:scale-[0.98] transition"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Password -->
            <div
                class="bg-[#F9FAFB] rounded-2xl p-6 shadow-sm border border-[#E5E7EB]"
                x-data="{ showCurrent: false, showNew: false }"
            >
                <h2 class="text-[18px] font-semibold mb-1 text-[#111827]">
                    Ubah Password
                </h2>
                <p class="text-xs text-gray-500 mb-4">
                    Pastikan password baru berbeda dengan password lama Anda.
                </p>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Password lama -->
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-[#4B5563]">Password Lama</label>
                        <div class="relative">
                            <input
                                :type="showCurrent ? 'text' : 'password'"
                                name="current_password"
                                required
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 pr-16 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Masukkan password lama"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 px-3 text-xs text-[#9CA3AF] hover:text-[#4B5563] flex items-center"
                                @click="showCurrent = !showCurrent"
                            >
                                <span x-show="!showCurrent">Tampil</span>
                                <span x-show="showCurrent">Sembunyi</span>
                            </button>
                        </div>
                    </div>

                    <!-- Password baru -->
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-[#4B5563]">Password Baru</label>
                        <div class="relative">
                            <input
                                :type="showNew ? 'text' : 'password'"
                                name="password"
                                required
                                class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 pr-16 text-sm outline-none
                                       focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                                placeholder="Minimal 6 karakter"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 px-3 text-xs text-[#9CA3AF] hover:text-[#4B5563] flex items-center"
                                @click="showNew = !showNew"
                            >
                                <span x-show="!showNew">Tampil</span>
                                <span x-show="showNew">Sembunyi</span>
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi password -->
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-[#4B5563]">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full rounded-xl border border-[#D1D5DC] bg-white px-3 py-2.5 text-sm outline-none
                                   focus:ring-2 focus:ring-[#0095E6]/60 focus:border-[#0095E6] transition"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-white text-[#111827] text-sm font-semibold px-4 py-2.5
                                   border border-[#D1D5DC] hover:border-[#0095E6] hover:text-[#0095E6]
                                   hover:shadow-sm transition"
                        >
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
