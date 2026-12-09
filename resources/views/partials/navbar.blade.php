@php
    $authUser = auth()->user();
    $displayName = $authUser?->name ?? 'Budi Santoso';
    $activeBranch = $authUser?->branch ?: 'Cabang Utama - Pasar Baru';
    $branchOptions = ['Cabang Utama - Pasar Baru', 'Cabang Pasar Kliwon'];
    $navbarNotifications = $notifications ?? [
        [
            'title' => 'Terminal #01 Tersinkron',
            'detail' => 'Katalog harga grosir & stok siap digunakan.',
            'time' => 'Baru saja',
        ],
    ];

    $isDashboard = request()->routeIs('dashboard', 'admin.dashboard') || request()->is('dashboard*', 'admin/dashboard*');
    $isProduk    = request()->routeIs('produk.*') || request()->is('produk*');
    $isUsers     = request()->routeIs('users.*', 'admin.users.*') || request()->is('users*', 'admin/users*');
    $isKasir     = request()->routeIs('pos.*', 'kasir.*') || request()->is('kasir*');

    $dashboardUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : url('/dashboard');
    $produkUrl    = Route::has('produk.index') ? route('produk.index') : url('/produk');
    $usersUrl     = Route::has('admin.users.index') ? route('admin.users.index') : url('/users');
    $posUrl       = Route::has('pos.index') ? route('pos.index') : url('/kasir/transaksi');
    $brandHomeUrl = ($authUser?->isAdmin()) ? $dashboardUrl : $posUrl;
@endphp

<header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 gap-4">

            <!-- Kiri: Logo & Navigasi Utama -->
            <div class="flex items-center gap-6 lg:gap-8">
                <!-- Brand Logo -->
                <a href="{{ $brandHomeUrl }}" class="flex items-center gap-2.5 group shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-red-600 flex items-center justify-center text-white font-extrabold text-lg shadow-sm shadow-red-600/20 group-hover:bg-red-700 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base sm:text-lg font-extrabold tracking-tight leading-none text-slate-900">
                            Warung<span class="text-red-600">Ku</span>
                        </span>
                        <span class="text-[11px] font-medium text-slate-400 tracking-wide mt-0.5">
                            Retail &amp; POS
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1">
                    @if($authUser?->isAdmin())
                        <a href="{{ $dashboardUrl }}"
                           class="px-3.5 py-2 rounded-xl text-sm transition {{ $isDashboard
                               ? 'font-bold text-red-600 bg-red-50/90 border border-red-100'
                               : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            Dashboard
                        </a>

                        <a href="{{ $produkUrl }}"
                           class="px-3.5 py-2 rounded-xl text-sm transition {{ $isProduk
                               ? 'font-bold text-red-600 bg-red-50/90 border border-red-100'
                               : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            Produk &amp; Grosir
                        </a>

                        <a href="{{ $usersUrl }}"
                           class="px-3.5 py-2 rounded-xl text-sm transition {{ $isUsers
                               ? 'font-bold text-red-600 bg-red-50/90 border border-red-100'
                               : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            Kelola User
                        </a>
                    @endif

                    @if($authUser && (in_array($authUser->role, ['admin', 'kasir']) || $authUser->isKasir()))
                        <a href="{{ route('pos.index') }}"
                           class="px-3.5 py-2 rounded-xl text-sm transition flex items-center gap-1.5 {{ $isKasir
                               ? 'font-bold text-red-600 bg-red-50/90 border border-red-100'
                               : 'font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <span>Halaman Kasir</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Kanan Navigasi: Dropdown Cabang, Notifikasi, Profil & Logout -->
            <div class="flex items-center gap-2.5 sm:gap-3.5">
                <!-- Dropdown Cabang -->
                <div class="relative hidden lg:block">
                    <button type="button"
                            id="navbarBranchBtn"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/90 hover:bg-slate-200/70 border border-slate-200/70 text-xs font-semibold text-slate-700 transition cursor-pointer">
                        <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                        </svg>
                        <span id="navbarBranchLabel" class="max-w-[150px] xl:max-w-none truncate">{{ $activeBranch }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div id="navbarBranchMenu" class="hidden absolute right-0 mt-2 w-64 bg-white border border-slate-100 rounded-2xl shadow-lg py-1.5 z-40">
                        <div class="px-3.5 py-2 border-b border-slate-100">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Lokasi Cabang Aktif</p>
                        </div>
                        @foreach($branchOptions as $branchOption)
                            <button type="button"
                                    data-nav-branch="{{ $branchOption }}"
                                    class="w-full text-left px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-red-50 hover:text-red-600 flex items-center justify-between transition cursor-pointer">
                                <span>{{ $branchOption }}</span>
                                <span data-nav-branch-dot class="w-2 h-2 rounded-full bg-emerald-500 {{ $activeBranch === $branchOption ? '' : 'hidden' }}"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Ikon Notifikasi -->
                <div class="relative">
                    <button type="button"
                            id="navbarNotifBtn"
                            aria-expanded="false"
                            class="relative p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                            title="Notifikasi Sistem">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <span id="navbarNotifDot" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-600 rounded-full ring-2 ring-white"></span>
                    </button>
                    <div id="navbarNotifMenu" class="hidden fixed sm:absolute left-4 right-4 sm:left-auto sm:right-0 top-16 sm:top-auto sm:mt-2 w-auto sm:w-80 bg-white border border-slate-100 rounded-2xl shadow-lg overflow-hidden z-40">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800">Notifikasi Sistem</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">Live</span>
                        </div>
                        <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
                            @foreach($navbarNotifications as $notif)
                                <div class="px-4 py-3 hover:bg-slate-50 transition">
                                    <p class="text-xs font-semibold text-slate-800">{{ $notif['title'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $notif['detail'] }}</p>
                                    @if(!empty($notif['time']))
                                        <p class="text-[10px] text-slate-400 mt-1">{{ $notif['time'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                <!-- Profil User Ringkas -->
                <div class="flex items-center gap-2.5">
                    <div class="relative w-9 h-9 rounded-full ring-2 ring-slate-100 bg-red-50 shrink-0">
                        @if($authUser?->photoUrl())
                            <img src="{{ $authUser->photoUrl() }}" alt="{{ $displayName }}" class="w-full h-full rounded-full object-cover">
                        @else
                            <svg viewBox="0 0 40 40" class="w-full h-full rounded-full" aria-hidden="true">
                                <rect width="40" height="40" fill="#FEE2E2" />
                                <circle cx="20" cy="15" r="7" fill="#F1C27D" />
                                <path d="M13 14c0-5 3-8 7-8s7 3 7 8c-1.5-2-4-3-7-3s-5.5 1-7 3Z" fill="#1E293B" />
                                <path d="M7 39c1-7 6-11 13-11s12 4 13 11" fill="#DC2626" />
                            </svg>
                        @endif
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 rounded-full ring-2 ring-white"></span>
                    </div>
                    <div class="hidden sm:flex flex-col text-left">
                        <span class="text-xs font-bold text-slate-800 leading-tight">{{ $authUser?->name ?? $displayName }}</span>
                        <span class="inline-flex items-center w-fit mt-0.5 px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $authUser?->isAdmin() ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600' }}">
                            {{ $authUser?->isAdmin() ? 'Admin Toko' : 'Kasir POS' }}
                        </span>
                    </div>
                </div>

                <!-- Link Keluar (Logout) -->
                <form method="POST" action="{{ route('logout') }}" class="ml-1">
                    @csrf
                    <button type="submit" class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer" title="Keluar dari Aplikasi">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span class="hidden lg:inline">Keluar</span>
                    </button>
                </form>

                <!-- Mobile Menu Toggle -->
                <button type="button"
                        id="sharedMobileNavBtn"
                        aria-label="Menu navigasi"
                        class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Navigation Drawer -->
        <nav id="sharedMobileNav" aria-label="Navigasi Mobile" class="hidden md:hidden border-t border-slate-100 py-3 space-y-1 text-sm">
            @if($authUser?->isAdmin())
                <a href="{{ $dashboardUrl }}" class="block px-3 py-2 rounded-xl {{ $isDashboard ? 'font-bold text-red-600 bg-red-50' : 'font-medium text-slate-600 hover:bg-slate-50' }}">Dashboard</a>
                <a href="{{ $produkUrl }}" class="block px-3 py-2 rounded-xl {{ $isProduk ? 'font-bold text-red-600 bg-red-50' : 'font-medium text-slate-600 hover:bg-slate-50' }}">Produk &amp; Grosir</a>
                <a href="{{ $usersUrl }}" class="block px-3 py-2 rounded-xl {{ $isUsers ? 'font-bold text-red-600 bg-red-50' : 'font-medium text-slate-600 hover:bg-slate-50' }}">Kelola User</a>
            @endif
            @if($authUser && (in_array($authUser->role, ['admin', 'kasir']) || $authUser->isKasir()))
                <a href="{{ route('pos.index') }}" class="block px-3 py-2 rounded-xl {{ $isKasir ? 'font-bold text-red-600 bg-red-50' : 'font-medium text-slate-600 hover:bg-slate-50' }}">Halaman Kasir</a>
            @endif
            <div class="pt-2 mt-2 border-t border-slate-100 px-3 flex items-center justify-between text-xs text-slate-500">
                <span>Cabang Aktif:</span>
                <span class="font-semibold text-slate-700">{{ $activeBranch }}</span>
            </div>
        </nav>
    </div>
</header>

<script>
    (() => {
        const branchBtn = document.getElementById('navbarBranchBtn');
        const branchMenu = document.getElementById('navbarBranchMenu');
        const branchLabel = document.getElementById('navbarBranchLabel');
        const notifBtn = document.getElementById('navbarNotifBtn');
        const notifMenu = document.getElementById('navbarNotifMenu');
        const notifDot = document.getElementById('navbarNotifDot');
        const mobileBtn = document.getElementById('sharedMobileNavBtn');
        const mobileNav = document.getElementById('sharedMobileNav');

        branchBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            notifMenu?.classList.add('hidden');
            branchMenu?.classList.toggle('hidden');
            branchBtn.setAttribute('aria-expanded', String(!branchMenu?.classList.contains('hidden')));
        });

        branchMenu?.querySelectorAll('[data-nav-branch]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const chosen = btn.dataset.navBranch || '';
                if (branchLabel && chosen) {
                    branchLabel.textContent = chosen;
                }
                branchMenu.querySelectorAll('[data-nav-branch-dot]').forEach((dot) => {
                    dot.classList.add('hidden');
                });
                btn.querySelector('[data-nav-branch-dot]')?.classList.remove('hidden');
                branchMenu.classList.add('hidden');
                branchBtn?.setAttribute('aria-expanded', 'false');
                document.dispatchEvent(new CustomEvent('warungku:branch-selected', { detail: { branch: chosen } }));
            });
        });

        notifBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            branchMenu?.classList.add('hidden');
            notifMenu?.classList.toggle('hidden');
            notifDot?.classList.add('hidden');
            notifBtn.setAttribute('aria-expanded', String(!notifMenu?.classList.contains('hidden')));
        });

        mobileBtn?.addEventListener('click', () => {
            mobileNav?.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (branchMenu && !branchMenu.contains(e.target) && !branchBtn?.contains(e.target)) {
                branchMenu.classList.add('hidden');
                branchBtn?.setAttribute('aria-expanded', 'false');
            }
            if (notifMenu && !notifMenu.contains(e.target) && !notifBtn?.contains(e.target)) {
                notifMenu.classList.add('hidden');
                notifBtn?.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>
