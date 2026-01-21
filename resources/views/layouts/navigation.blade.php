    <nav x-data="{ open: false }" class="sticky top-0 z-50">
        @hasanyrole('supervisor|stafresepsionis')
            <aside class="fixed inset-y-0 left-0 hidden md:flex md:w-72 md:flex-col
                        border-r border-white/20 dark:border-slate-800
                        bg-white/85 dark:bg-slate-900/85 backdrop-blur-md">
                {{-- Brand / Header (gradasi brand) --}}
                <div class="h-16 px-5 flex items-center border-b border-white/20 dark:border-slate-800
                            bg-gradient-to-r from-[#118EEE] to-[#0D64B8]">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <x-application-logo class="block h-8 w-auto text-white fill-current" />
                        <span class="text-white text-lg font-semibold tracking-wide">Sindang Restu</span>
                    </a>
                </div>

                {{-- User mini card --}}
                <div class="px-5 py-3 border-b border-white/20 dark:border-slate-800 bg-white/70 dark:bg-slate-900/60 backdrop-blur">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-slate-600 dark:text-slate-400 truncate">
                                {{ Auth::user()->email }}
                            </div>
                        </div>
                        <span class="text-[10px] px-2 py-1 rounded-full
                                    bg-[#118EEE]/10 text-[#0D64B8] dark:bg-[#118EEE]/15 dark:text-[#8FC7FF]">
                            @if(auth()->user()->hasRole('supervisor')) Supervisor
                            @elseif(auth()->user()->hasRole('stafresepsionis')) Resepsionis
                            @else User @endif
                        </span>
                    </div>
                </div>

                {{-- Menu --}}
                <div class="flex-1 overflow-y-auto py-4 scrollbar-thin scrollbar-thumb-slate-300 dark:scrollbar-thumb-slate-700">
                    <nav class="space-y-5">

                        {{-- SECTION: Ringkasan --}}
                        <div>
                            <div class="px-5 mb-1 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Ringkasan
                            </div>
                            <div class="space-y-1">
                                <x-side-link
                                    :href="route('dashboard')"
                                    :active="request()->routeIs('dashboard')"
                                    :icon="<<<'SVG'
                                        <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                        <path d='M3 12l9-9 9 9' />
                                        <path d='M9 21V9h6v12' />
                                        </svg>
                                    SVG">
                                    {{ __('Dashboard') }}
                                </x-side-link>
                            </div>
                        </div>

                        {{-- SECTION: Operasional Harian --}}
                        <div>
                            <div class="px-5 mb-1 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Operasional Harian
                            </div>
                            <div class="space-y-1">
                                @if(Route::has('reservasis.index'))
                                    <x-side-link
                                        :href="route('reservasis.index')"
                                        :active="request()->routeIs('reservasis.index') || request()->routeIs('reservasis.show')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                            <rect x='3' y='4' width='18' height='18' rx='2'/>
                                            <path d='M16 2v4M8 2v4M3 10h18'/>
                                            </svg>
                                        SVG">
                                        {{ __('Reservasi') }}
                                    </x-side-link>
                                @endif
                                
                                @if(Route::has('reservasis.propertis'))
                                    <x-side-link
                                        :href="route('reservasis.propertis')"
                                        :active="request()->routeIs('reservasis.propertis')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                                <path d='M3 10l9-7 9 7v8a2 2 0 0 1-2 2h-4m-6 0H5a2 2 0 0 1-2-2v-8z' />
                                                <path d='M9 21v-6h6v6' />
                                                <path d='M16 7h3' />
                                                <path d='M18.5 4.5v5' />
                                            </svg>
                                        SVG">
                                        {{ __('Pemesanan') }}
                                    </x-side-link>
                                @endif

                                @if(Route::has('pembayarans.index'))
                                    <x-side-link
                                        :href="route('pembayarans.index')"
                                        :active="request()->routeIs('pembayarans.*')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                            <rect x='2' y='5' width='20' height='14' rx='2'/>
                                            <path d='M2 10h20'/>
                                            </svg>
                                        SVG">
                                        {{ __('Pembayaran') }}
                                    </x-side-link>
                                @endif
                            </div>
                        </div>

                        {{-- SECTION: Manajemen Properti --}}
                        <div>
                            @role('supervisor')
                            <div class="px-5 mb-1 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Manajemen Properti
                            </div>
                            @endrole
                            <div class="space-y-1">
                                @role('supervisor') 
                                @if(Route::has('propertis.index'))
                                    <x-side-link
                                        :href="route('propertis.index')"
                                        :active="request()->routeIs('propertis.*')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                            <rect x='3' y='4' width='18' height='16' rx='2'/>
                                            <path d='M3 10h18'/>
                                            </svg>
                                        SVG">
                                        {{ __('Propertis') }}
                                    </x-side-link>
                                @endif
                                @endrole
                                
                                @role('supervisor')
                                @if(Route::has('availability.propertis.index'))
                                    <x-side-link
                                        :href="route('availability.propertis.index')"
                                        :active="request()->routeIs('availability.propertis.*')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                                <rect x='3' y='4' width='18' height='16' rx='2'/>
                                                <path d='M3 10h18'/>
                                            </svg>
                                        SVG">
                                        {{ __('Ketersediaan') }}
                                    </x-side-link>
                                @endif
                                @endrole

                                @role('supervisor') 
                                @if(Route::has('layanan-tambahans.index'))
                                    <x-side-link
                                        :href="route('layanan-tambahans.index')"
                                        :active="request()->routeIs('layanan-tambahans.*')"
                                        :icon="<<<'SVG'
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                            <path d='M12 5v14M5 12h14'/>
                                            </svg>
                                        SVG">
                                        {{ __('Layanan Tambahan') }}
                                    </x-side-link>
                                @endif
                                @endrole
                            </div>
                        </div>

                        {{-- SECTION: User Management (Supervisor & Resepsionis) --}}
                        @hasanyrole('supervisor|stafresepsionis')
                            <div>
                                <div class="px-5 mb-1 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    {{ __('User Management') }}
                                </div>
                                <div class="space-y-1">
                                    {{-- Data Tamu: Supervisor & Resepsionis --}}
                                    @if(Route::has('data-tamu.index'))
                                        <x-side-link
                                            :href="route('data-tamu.index')"
                                            :active="request()->routeIs('data-tamu.*')"
                                            :icon="<<<'SVG'
                                                <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                                    <path d='M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm6 3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM7 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0z'/>
                                                </svg>
                                            SVG">
                                            {{ __('Data Tamu') }}
                                        </x-side-link>
                                    @endif
                                    
                                    {{-- Data Karyawan: HANYA Supervisor --}}
                                    @role('supervisor')
                                        @if(Route::has('data-karyawan.index'))
                                            <x-side-link
                                                :href="route('data-karyawan.index')"
                                                :active="request()->routeIs('data-karyawan.*')"
                                                :icon="<<<'SVG'
                                                    <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                                                        <path d='M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z'/>
                                                    </svg>
                                                SVG">
                                                {{ __('Data Karyawan') }}
                                            </x-side-link>
                                        @endif
                                    @endrole
                                </div>
                            </div>
                        @endhasanyrole
                    </nav>
                </div>

                {{-- Footer actions --}}
                <div class="p-4 border-t border-white/20 dark:border-slate-800 bg-white/70 dark:bg-slate-900/60 backdrop-blur">
                    <div class="flex gap-2">
                        <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center px-3 py-2 text-sm rounded-md
                                bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200
                                hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            {{ __('Profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="inline-flex items-center px-3 py-2 text-sm rounded-md
                                        bg-red-500/10 text-red-700 dark:text-red-300
                                        hover:bg-red-500/20 transition">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- ====== TOPBAR (mobile) untuk role internal ====== --}}
            <div class="md:hidden sticky top-0 bg-white/75 dark:bg-slate-900/75 backdrop-blur border-b border-white/20 dark:border-slate-800" x-data="{ open:false }">
                <div class="px-4 py-3 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-7 w-auto text-[#118EEE] dark:text-[#8FC7FF] fill-current" />
                        <span class="text-base font-semibold text-slate-900 dark:text-slate-100">Sindang Restu</span>
                    </a>
                    <button @click="open = !open"
                            class="p-2 rounded-md text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div x-show="open" x-cloak class="px-2 pb-3 space-y-4">
                    {{-- Group: Ringkasan --}}
                    <div class="space-y-1">
                        <div class="px-2 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Ringkasan
                        </div>
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-responsive-nav-link>
                    </div>

                    {{-- Group: Operasional Harian --}}
                    <div class="space-y-1">
                        <div class="px-2 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Operasional Harian
                        </div>
                        @if(Route::has('reservasis.index'))
                            <x-responsive-nav-link :href="route('reservasis.index')" :active="request()->routeIs('reservasis.*')">
                                {{ __('Reservasi') }}
                            </x-responsive-nav-link>
                        @endif
                        @if(Route::has('reservasis.propertis'))
                            <x-responsive-nav-link :href="route('reservasis.propertis')" :active="request()->routeIs('reservasis.propertis')">
                                {{ __('Pemesanan') }}
                            </x-responsive-nav-link>
                        @endif
                        @if(Route::has('pembayarans.index'))
                            <x-responsive-nav-link :href="route('pembayarans.index')" :active="request()->routeIs('pembayarans.*')">
                                {{ __('Pembayaran') }}
                            </x-responsive-nav-link>
                        @endif
                    </div>

                    {{-- Group: Manajemen Properti --}}
                    <div class="space-y-1">
                        <div class="px-2 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Manajemen Properti
                        </div>
                        @if(Route::has('propertis.index'))
                            <x-responsive-nav-link :href="route('propertis.index')" :active="request()->routeIs('propertis.*')">
                                {{ __('Propertis') }}
                            </x-responsive-nav-link>
                        @endif
                        @if(Route::has('availability.propertis.index'))
                            <x-responsive-nav-link :href="route('availability.propertis.index')" :active="request()->routeIs('availability.propertis.*')">
                                {{ __('Ketersediaan') }}
                            </x-responsive-nav-link>
                        @endif
                        @if(Route::has('layanan-tambahans.index'))
                            <x-responsive-nav-link :href="route('layanan-tambahans.index')" :active="request()->routeIs('layanan-tambahans.*')">
                                {{ __('Layanan Tambahan') }}
                            </x-responsive-nav-link>
                        @endif
                    </div>

                    {{-- Group: Admin + Akun --}}
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-1">
                        @role('supervisor')
                            @if(Route::has('users.index'))
                                <div class="px-2 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Admin Area
                                </div>
                                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                                    {{ __('Pengguna') }}
                                </x-responsive-nav-link>
                            @endif
                        @endrole

                        <div class="px-2 mt-2 text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Akun
                        </div>
                        <x-responsive-nav-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            </div>
        @else
            {{-- NAVBAR TAMU --}}
            <header class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur border-b border-slate-100/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
                    {{-- Brand --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-extrabold text-xl">
                        <x-application-logo class="block h-8 w-auto text-[#118EEE] dark:text-[#8FC7FF] fill-current" />
                        Sindang Restu
                    </a>

                    {{-- Menu desktop --}}
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                        {{-- DASHBOARD --}}
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Beranda') }}
                        </x-nav-link>

                        {{-- KATALOG (buat reservasi / pilih properti) --}}
                        @if(Route::has('reservasis.create'))
                            <x-nav-link :href="route('katalog.index')" :active="request()->routeIs('katalog.index')">
                                {{ __('Katalog') }}
                            </x-nav-link>
                        @endif

                        {{-- RIWAYAT RESERVASI --}}
                        @if(Route::has('reservasis.index'))
                            <x-nav-link :href="route('tamu.riwayat.index')" :active="request()->routeIs('tamu.riwayat.*')">
                                {{ __('Riwayat Reservasi') }}
                            </x-nav-link>
                        @endif
                    </nav>

                    {{-- Auth area desktop --}}
                    <div class="hidden md:flex items-center gap-3">
                        @if (Route::has('login'))
                            @auth
                                {{-- DROPDOWN USER (desktop) --}}
                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button
                                            class="inline-flex items-center gap-2 px-3 py-2 text-sm leading-4 font-medium rounded-xl
                                                text-slate-700 dark:text-slate-200
                                                hover:bg-slate-100 dark:hover:bg-slate-800"
                                            aria-label="User menu"
                                        >
                                            <span class="truncate max-w-[140px]">
                                                {{ Auth::user()->name }}
                                            </span>
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.188l3.71-3.957a.75.75 0 111.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('profile.edit')">
                                            {{ __('Profile') }}
                                        </x-dropdown-link>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link
                                                :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                            >
                                                {{ __('Log Out') }}
                                            </x-dropdown-link>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            @else
                                {{-- Guest: Masuk / Daftar --}}
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50"
                                >Masuk</a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 text-sm font-medium text-white hover:bg-slate-800"
                                    >Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </div>

                    {{-- Tombol hamburger (mobile) --}}
                    <button
                        @click="open = !open"
                        class="md:hidden p-2 rounded-lg border border-slate-200 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800"
                        aria-label="Open Menu"
                        :aria-expanded="open"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                                :class="{ 'hidden': open }"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                                :class="{ 'hidden': !open }"
                            />
                        </svg>
                    </button>
                </div>

                {{-- Mobile menu --}}
                <div
                    class="md:hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900"
                    x-show="open"
                    x-transition.opacity
                    x-cloak
                >
                    <div class="px-4 py-3 flex flex-col gap-3 text-sm">
                        {{-- NAV MOBILE --}}
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" @click="open = false">
                            {{ __('Dashboard') }}
                        </x-responsive-nav-link>

                        @if(Route::has('reservasis.create'))
                            <x-responsive-nav-link :href="route('reservasis.create')" :active="request()->routeIs('reservasis.create')" @click="open = false">
                                {{ __('Katalog') }}
                            </x-responsive-nav-link>
                        @endif

                        @if(Route::has('reservasis.index'))
                            <x-responsive-nav-link
                                :href="route('reservasis.index')"
                                :active="request()->routeIs('reservasis.index') || request()->routeIs('reservasis.show')"
                                @click="open = false"
                            >
                                {{ __('Riwayat Reservasi') }}
                            </x-responsive-nav-link>
                        @endif

                        {{-- AUTH (Breeze) - Mobile --}}
                        @if (Route::has('login'))
                            @auth
                                <div class="mt-3 space-y-1 border-t border-slate-200 dark:border-slate-800 pt-3">
                                    <x-responsive-nav-link :href="route('profile.edit')" @click="open = false">
                                        {{ __('Profile') }}
                                    </x-responsive-nav-link>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-responsive-nav-link
                                            :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();"
                                        >
                                            {{ __('Log Out') }}
                                        </x-responsive-nav-link>
                                    </form>
                                </div>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 text-slate-700 dark:text-slate-200"
                                    @click="open = false"
                                >Masuk</a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white"
                                        @click="open = false"
                                    >Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </header>
        @endhasanyrole

    </nav>
