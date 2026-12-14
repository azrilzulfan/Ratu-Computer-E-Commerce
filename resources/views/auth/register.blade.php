<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ratu Computer</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS utama (sama seperti page lain) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div
        x-data="{ show: false, showPassword: false }"
        x-init="show = true"
        x-cloak
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="w-full max-w-5xl mx-auto px-4"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 bg-white rounded-2xl shadow-[0_0_1px_rgba(0,0,0,0.04),0_20px_45px_rgba(15,23,42,0.10)] overflow-hidden">

            <!-- Panel kiri: Info / Login -->
            <div class="flex flex-col bg-company text-white p-8 justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] mb-3 opacity-80">Ratu Computer</p>
                    <h2 class="text-2xl font-semibold leading-snug mb-4">
                        Daftar dan mulai bangun<br>PC impianmu
                    </h2>
                    <p class="text-sm opacity-90 leading-relaxed">
                        Nikmati akses ke katalog produk yang lengkap, promo menarik,
                        dan layanan perakitan profesional dari Ratu Computer.
                    </p>
                </div>

                <div class="mt-8">
                    <p class="text-xs mb-2 opacity-90">Sudah punya akun?</p>
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-white/90 text-gray-900 hover:bg-white text-sm font-medium rounded-lg transition-all duration-200 focus:outline-none cursor-pointer"
                    >
                        Masuk Sekarang
                    </a>
                </div>
            </div>

            <!-- Panel kanan: Form Register -->
            <div class="p-8 md:p-10 flex items-center">
                <div class="w-full">
                    <div class="flex justify-center mb-6">
                        <img src="{{ asset('img/logoratu.png') }}" alt="Ratu Computer Logo" class="h-12">
                    </div>

                    <h1 class="text-xl font-semibold text-center mb-[100px] text-[#111827]">
                        Buat akun baru
                    </h1>

                    <!-- Alert Message -->
                    @if (session('error'))
                        <div class="mb-4 text-sm rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 text-sm rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM REGISTER -->
                    <form class="space-y-4" method="POST" action="{{ route('register.post') }}">
                        @csrf

                        <!-- Nama -->
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-gray-600">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama') }}"
                                placeholder="Nama lengkap"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none
                                        focus:ring-2 focus:ring-primary/60 focus:border-primary transition"
                                required
                            >
                        </div>

                        <!-- Email + Telepon -->
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-600">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none
                                           focus:ring-2 focus:ring-primary/60 focus:border-primary transition"
                                    required
                                >
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-600">No. Telepon</label>
                                <input
                                    type="tel"
                                    name="no_telepon"
                                    value="{{ old('no_telepon') }}"
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none
                                           focus:ring-2 focus:ring-primary/60 focus:border-primary transition"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="space-y-1">
                            <label class="text-xs font-medium text-gray-600">Password</label>
                            <div class="relative">
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none
                                           focus:ring-2 focus:ring-primary/60 focus:border-primary transition"
                                    required
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-[#9CA3AF] hover:text-gray-600 text-xs"
                                    @click="showPassword = !showPassword"
                                >
                                    <span x-show="!showPassword">Tampil</span>
                                    <span x-show="showPassword">Sembunyi</span>
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-company text-white hover:opacity-95 text-sm font-medium rounded-lg transition-all duration-200 focus:outline-none cursor-pointer"
                        >
                            Register
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
