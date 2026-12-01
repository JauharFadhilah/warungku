<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - WarungKu v2.4</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col items-center justify-center px-4 py-10" style="font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;">

    <!-- Main Card -->
    <main class="w-full max-w-md bg-white rounded-3xl shadow-2xl shadow-slate-200/80 border border-slate-100 p-8 sm:p-10">

        <!-- Header & Branding -->
        <div class="text-center mb-8">
            <div class="mx-auto mb-4 w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-600/25 ring-4 ring-white">
                <!-- Storefront & POS Register Icon -->
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 9l1.5-4.5A2 2 0 0 1 6.4 3h11.2a2 2 0 0 1 1.9 1.5L21 9" />
                    <path d="M3 9a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 3 0" />
                    <rect x="5" y="12.5" width="14" height="7.5" rx="1.5" />
                    <path d="M8.5 16.25h.01M12 16.25h.01M15.5 16.25h.01" stroke-width="2.4" />
                </svg>
            </div>

            <div class="inline-flex items-center justify-center gap-2">
                <h1 class="text-3xl font-bold tracking-tight">
                    <span class="text-slate-900">Warung</span><span class="text-red-600">Ku</span>
                </h1>
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold tracking-wide bg-red-50 text-red-600 border border-red-100">
                    v2.4
                </span>
            </div>

            <p class="text-sm text-slate-500 mt-1.5">
                Sistem Kasir &amp; Manajemen Toko
            </p>
        </div>

        <!-- Session Status / Error Alert -->
        @if (session('status'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-700" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-medium text-red-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5" id="loginForm">
            @csrf

            <!-- Alamat Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Alamat Email
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <!-- Mail Icon -->
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', 'kasir@warungku.id') }}"
                        placeholder="kasir@warungku.id"
                        required
                        autofocus
                        autocomplete="email"
                        class="w-full rounded-xl bg-blue-50/40 border @error('email') border-red-400 bg-red-50/30 @else border-slate-200/80 @enderror pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 transition-all focus:bg-white focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"
                    >
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kata Sandi -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kata Sandi
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <!-- Lock Icon -->
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="10" rx="2" />
                            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                        </svg>
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl bg-blue-50/40 border @error('password') border-red-400 bg-red-50/30 @else border-slate-200/80 @enderror pl-11 pr-11 py-3 text-sm text-slate-800 placeholder-slate-400 transition-all focus:bg-white focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer focus:outline-none"
                    >
                        <!-- Eye Icon (Show) -->
                        <svg id="eyeIconShow" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <!-- Eye Off Icon (Hide) -->
                        <svg id="eyeIconHide" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                            <line x1="2" y1="2" x2="22" y2="22" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Baris Opsi Form -->
            <div class="flex items-center justify-between text-sm pt-0.5">
                <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none text-slate-600">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-red-600 accent-red-600 focus:ring-red-500 cursor-pointer"
                    >
                    <span class="text-xs sm:text-sm font-medium text-slate-600">Ingat saya</span>
                </label>

                {{-- <a
                    href="{{ Route::has('password.request') ? route('password.request') : '#lupa-kata-sandi' }}"
                    class="text-xs sm:text-sm font-semibold text-red-600 hover:text-red-700 transition-colors"
                >
                    Lupa Kata Sandi?
                </a> --}}
            </div>

            <!-- Tombol Utama -->
            <button
                type="submit"
                class="w-full bg-red-600 hover:bg-red-700 active:scale-[0.99] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-red-500/30 transition-all flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
            >
                <span>Masuk ke Sistem</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </button>
        </form>

        {{-- <!-- Opsi Quick Login -->
        <section class="mt-6 bg-blue-50/40 rounded-xl p-4 border border-slate-100" aria-label="Akun Demo Cepat">
            <div class="flex items-center gap-1.5 mb-3">
                <!-- Info Icon -->
                <svg class="w-4 h-4 text-red-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 16v-4" />
                    <path d="M12 8h.01" />
                </svg>
                <h2 class="text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    PILIH AKUN DEMO CEPAT
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <!-- Card Kasir -->
                <button
                    type="button"
                    data-demo-account
                    data-email="kasir@warungku.id"
                    data-password="123456"
                    class="demo-account-btn group w-full bg-white hover:border-red-300 hover:shadow-sm border border-slate-200/80 rounded-xl p-3 flex items-center justify-between gap-2 text-left transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500/20"
                >
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-800 group-hover:text-red-600 transition-colors">
                            Kasir
                        </p>
                        <p class="text-[11px] text-slate-500 truncate">
                            kasir@warungku.id
                        </p>
                    </div>
                    <!-- Enter / Login Arrow Icon -->
                    <svg class="w-4 h-4 text-red-500 shrink-0 group-hover:translate-x-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                </button>

                <!-- Card Admin Toko -->
                <button
                    type="button"
                    data-demo-account
                    data-email="admin@warungku.id"
                    data-password="123456"
                    class="demo-account-btn group w-full bg-white hover:border-red-300 hover:shadow-sm border border-slate-200/80 rounded-xl p-3 flex items-center justify-between gap-2 text-left transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500/20"
                >
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-800 group-hover:text-red-600 transition-colors">
                            Admin Toko
                        </p>
                        <p class="text-[11px] text-slate-500 truncate">
                            admin@warungku.id
                        </p>
                    </div>
                    <!-- Shield Check Icon -->
                    <svg class="w-4 h-4 text-red-500 shrink-0 group-hover:scale-105 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </button>
            </div>

            <p class="text-center text-xs text-slate-500 mt-3">
                Sandi default: <span class="font-bold text-slate-700">123456</span>
            </p>
        </section>
    </main> --}}

    <!-- Footer (Luar Card) -->
    <footer class="mt-7 flex flex-col items-center gap-3 text-center">
        <div class="inline-flex items-center gap-2 bg-white px-4 py-1.5 rounded-full shadow-sm border border-slate-100 text-xs text-slate-500">
            <!-- Green Lock Icon -->
            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="11" width="16" height="10" rx="2" />
                <path d="M8 11V7a4 4 0 0 1 8 0v4" />
            </svg>
            <span>Koneksi Terenkripsi SSL 256-bit</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
            <span class="font-semibold text-emerald-600">Aktif</span>
        </div>

        <p class="text-xs text-slate-400">
            &copy; 2025 WarungKu Retail Solusindo. &bull; Made with Merah Putih
        </p>
    </footer>

    <!-- Interactive Script: Password Toggle & Quick Demo Login -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const eyeIconShow = document.getElementById('eyeIconShow');
            const eyeIconHide = document.getElementById('eyeIconHide');
            const demoButtons = document.querySelectorAll('[data-demo-account]');

            // Toggle visibility kata sandi
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', () => {
                    const isHidden = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                    togglePasswordBtn.setAttribute('aria-pressed', String(isHidden));
                    togglePasswordBtn.setAttribute(
                        'aria-label',
                        isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                    );
                    eyeIconShow.classList.toggle('hidden', isHidden);
                    eyeIconHide.classList.toggle('hidden', !isHidden);
                });
            }

            // Isi otomatis form dari card akun demo cepat
            demoButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const demoEmail = button.dataset.email || '';
                    const demoPassword = button.dataset.password || '';

                    if (emailInput) {
                        emailInput.value = demoEmail;
                    }
                    if (passwordInput) {
                        passwordInput.value = demoPassword;
                        passwordInput.focus();
                    }

                    // Tandai card demo yang sedang aktif dipilih
                    demoButtons.forEach((btn) => {
                        btn.classList.remove('border-red-500', 'ring-2', 'ring-red-500/20', 'bg-red-50/30');
                        btn.classList.add('border-slate-200/80', 'bg-white');
                    });
                    button.classList.remove('border-slate-200/80', 'bg-white');
                    button.classList.add('border-red-500', 'ring-2', 'ring-red-500/20', 'bg-red-50/30');
                });
            });
        });
    </script>
</body>
</html>
