<x-app-layout>
    @hasanyrole('supervisor|stafresepsionis')
        {{-- ================= DASHBOARD INTERNAL (SUPERVISOR / STAF RESEPSIONIS) ================= --}}
        <x-slot name="header">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Dashboard Resepsionis & Supervisor
                    </h2>
                    <p class="text-sm text-slate-500">
                        Ringkasan operasional hari ini di Sindang Restu Villa &amp; Glamping.
                    </p>
                </div>
                <div class="text-xs sm:text-sm text-slate-500">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </x-slot>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                {{-- ====== RINGKASAN ANGKA (STAF BISA LIHAT, SUPERVISOR PUNYA EXTRA) ====== --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {{-- Total Reservasi Hari Ini --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-xs font-medium text-slate-500">Reservasi Hari Ini</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                            {{ $internalStats['totalReservasiHariIni'] ?? 0 }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Check-in yang terjadwal hari ini.</p>
                    </div>

                    {{-- Check-in Hari Ini --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-xs font-medium text-slate-500">Check-in</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                            {{ $internalStats['checkinHariIni'] ?? 0 }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Tamu yang sudah proses check-in.</p>
                    </div>

                    {{-- Check-out Hari Ini --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-xs font-medium text-slate-500">Check-out</p>
                        <p class="mt-2 text-2xl font-bold text-sky-600 dark:text-sky-400">
                            {{ $internalStats['checkoutHariIni'] ?? 0 }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Tamu yang selesai menginap hari ini.</p>
                    </div>

                    {{-- Pembayaran Pending --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-xs font-medium text-slate-500">Pembayaran Menunggu</p>
                        <p class="mt-2 text-2xl font-bold text-amber-600 dark:text-amber-400">
                            {{ $internalStats['pendingPayment'] ?? 0 }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Butuh verifikasi / follow-up.</p>
                    </div>
                </div>

                {{-- ====== KHUSUS SUPERVISOR: RINGKASAN PROPERTI & REVENUE ====== --}}
                @role('supervisor')
                    {{-- Filter Revenue --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-3">Filter Revenue</p>
                        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3">
                            <div class="flex-1 min-w-[140px]">
                                <label for="year" class="block text-xs font-medium text-slate-500 mb-1">Tahun</label>
                                <select name="year" id="year" 
                                    class="w-full px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-sky-500">
                                    @foreach($availableYears as $year)
                                        <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex-1 min-w-[140px]">
                                <label for="month" class="block text-xs font-medium text-slate-500 mb-1">Bulan</label>
                                <select name="month" id="month" 
                                    class="w-full px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-sky-500">
                                    @php
                                        $bulanIndo = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                    @endphp
                                    @foreach($bulanIndo as $num => $nama)
                                        <option value="{{ $num }}" {{ $selectedMonth == $num ? 'selected' : '' }}>
                                            {{ $nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" 
                                class="px-4 py-2 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 rounded-lg transition-colors">
                                Tampilkan
                            </button>
                        </form>
                    </div>

                    {{-- Grid Revenue & Status Properti --}}
                    <div class="grid gap-4 lg:grid-cols-3">
                        {{-- Properti tersedia / tidak --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Status Properti</p>
                                <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <p class="text-xs text-slate-500">Tersedia</p>
                                        <p class="text-xl font-bold text-emerald-600">
                                            {{ $internalStats['propertiTersedia'] ?? 0 }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-500">Tidak Tersedia</p>
                                        <p class="text-xl font-bold text-rose-600">
                                            {{ $internalStats['propertiTidakTersedia'] ?? 0 }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('propertis.index') ?? '#' }}"
                            class="mt-4 inline-flex items-center gap-1.5 text-xs text-sky-600 hover:text-sky-700">
                                Kelola properti
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>

                        {{-- Revenue bulan terpilih --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                            <p class="text-xs font-medium text-slate-500">
                                Revenue {{ $bulanIndo[$selectedMonth] ?? '' }} {{ $selectedYear }}
                            </p>
                            <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                                Rp{{ number_format($internalStats['revenueBulanIni'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                Pembayaran yang sudah tercatat <span class="font-semibold">lunas</span>.
                            </p>
                        </div>

                        {{-- Revenue tahun terpilih --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                            <p class="text-xs font-medium text-slate-500">
                                Total Revenue Tahun {{ $selectedYear }}
                            </p>
                            <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                                Rp{{ number_format($internalStats['revenueTahunIni'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                Akumulasi pembayaran lunas tahun {{ $selectedYear }}.
                            </p>
                        </div>
                    </div>

                    {{-- Grafik Revenue per Bulan --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-4">
                            Grafik Revenue Tahun {{ $selectedYear }}
                        </p>
                        <div class="grid grid-cols-12 gap-2 h-48">
                            @foreach($revenueByMonth as $bulan => $total)
                                @php
                                    $maxRevenue = $revenueByMonth->max();
                                    $heightPx = $maxRevenue > 0 ? round(($total / $maxRevenue) * 176) : 0; // 176px = 11rem (h-48 minus label)
                                @endphp
                                <div class="flex flex-col-reverse items-center gap-1">
                                    <span class="text-[10px] text-slate-500">
                                        {{ substr($bulanIndo[$bulan], 0, 3) }}
                                    </span>
                                    <div class="relative w-full group flex-1 flex items-end">
                                        <div class="w-full bg-sky-500 hover:bg-sky-600 rounded-t transition-all duration-300 cursor-pointer"
                                            style="height: {{ $heightPx }}px; min-height: {{ $total > 0 ? '8px' : '0' }};">
                                        </div>
                                        {{-- Tooltip --}}
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block z-10 pointer-events-none">
                                            <div class="bg-slate-900 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap shadow-lg">
                                                {{ $bulanIndo[$bulan] }}<br>
                                                Rp{{ number_format($total, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endrole

                {{-- ====== DAFTAR OPERASIONAL HARI INI ====== --}}
                <div class="grid gap-6 lg:grid-cols-3">
                    {{-- Check-in hari ini --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Check-in Hari Ini
                            </p>
                            <span class="text-xs text-slate-400">
                                {{ $todayCheckins->count() }} tamu
                            </span>
                        </div>

                        @if($todayCheckins->isEmpty())
                            <p class="text-xs text-slate-500">Belum ada tamu yang dijadwalkan check-in hari ini.</p>
                        @else
                            <ul class="space-y-2 max-h-64 overflow-auto text-xs">
                                @foreach($todayCheckins as $r)
                                    <li class="flex items-start justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-2 last:border-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-100">
                                                {{ $r->nama_tamu_display }}
                                            </p>
                                            <p class="text-slate-500">
                                                {{ $r->properti->nama_properti ?? '-' }}
                                            </p>
                                            <p class="text-[11px] text-slate-400">
                                                Check-in: {{ $r->tgl_checkin->format('d M Y') }} • {{ $r->jumlah_tamu }} tamu
                                            </p>
                                        </div>
                                        <a href="{{ route('reservasis.show', $r) }}"
                                        class="inline-flex items-center text-[11px] text-sky-600 hover:text-sky-700">
                                            Detail
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- Check-out hari ini --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Check-out Hari Ini
                            </p>
                            <span class="text-xs text-slate-400">
                                {{ $todayCheckouts->count() }} tamu
                            </span>
                        </div>

                        @if($todayCheckouts->isEmpty())
                            <p class="text-xs text-slate-500">Belum ada tamu yang dijadwalkan check-out hari ini.</p>
                        @else
                            <ul class="space-y-2 max-h-64 overflow-auto text-xs">
                                @foreach($todayCheckouts as $r)
                                    <li class="flex items-start justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-2 last:border-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-100">
                                                {{ $r->nama_tamu_display }}
                                            </p>
                                            <p class="text-slate-500">
                                                {{ $r->properti->nama_properti ?? '-' }}
                                            </p>
                                            <p class="text-[11px] text-slate-400">
                                                Check-out: {{ $r->tgl_checkout->format('d M Y') }} • {{ $r->jumlah_tamu }} tamu
                                            </p>
                                        </div>
                                        <a href="{{ route('reservasis.show', $r) }}"
                                        class="inline-flex items-center text-[11px] text-sky-600 hover:text-sky-700">
                                            Detail
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- Pembayaran menunggu verifikasi --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Pembayaran Menunggu Verifikasi
                            </p>
                            <span class="text-xs text-slate-400">
                                {{ $pendingPayments->count() }} transaksi
                            </span>
                        </div>

                        @if($pendingPayments->isEmpty())
                            <p class="text-xs text-slate-500">Tidak ada pembayaran yang menunggu verifikasi.</p>
                        @else
                            <ul class="space-y-2 max-h-64 overflow-auto text-xs">
                                @foreach($pendingPayments as $pay)
                                    <li class="flex items-start justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-2 last:border-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-100">
                                                #{{ $pay->reservasi->id ?? '-' }} —
                                                {{ $pay->reservasi->nama_tamu_display ?? '-' }}
                                            </p>
                                            <p class="text-slate-500">
                                                {{ $pay->reservasi->properti->nama_properti ?? '-' }}
                                            </p>
                                            <p class="text-[11px] text-slate-400">
                                                Total: Rp{{ number_format($pay->total_bayar, 0, ',', '.') }} •
                                                {{ $pay->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>
                                        <a href="{{ route('reservasis.show', $pay->reservasi) }}"
                                        class="inline-flex items-center text-[11px] text-amber-600 hover:text-amber-700">
                                            Verifikasi
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- ================= DASHBOARD TAMU (LANDING PAGE) ================= --}}
        <div class="bg-white text-slate-800">
            <!-- Hero -->
            <section id="home" class="relative overflow-hidden min-h-[70vh] md:min-h-[80vh] flex items-center">
                {{-- Background image --}}
                <div class="absolute inset-0">
                    <img
                        src="https://mindtrip.ai/cdn-cgi/image/format=webp,w=1440/https://tcdn.mindtrip.ai/images/329931/14phyk2.png"
                        alt="Sindang Restu hero"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-slate-900/50"></div>
                </div>

                {{-- Konten di atas gambar --}}
                <div class="container mx-auto px-4 py-20 md:py-28 text-white relative z-10">
                    <div class="max-w-2xl">
                        <span class="inline-block text-xs uppercase tracking-widest bg-white/10 rounded-full px-3 py-1 mb-4">
                            Villa & Glamping • Sindang Restu
                        </span>
                        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                            Rasakan Liburan Nyaman di Villa & Glamping
                        </h1>
                        <p class="mt-4 md:text-lg text-white/90">
                            Pilihan private villa & tenda glamping untuk keluarga maupun rombongan—udara sejuk, suasana asri, dan akses mudah. Hubungi kami untuk tanggal terbaik.
                        </p>
                    </div>
                </div>
            </section>

            @role('tamu')
                <section id="rooms" class="py-16 md:py-24 bg-slate-50" x-data="{ openId: null }">
                    <div class="container mx-auto px-4">
                        <div class="flex items-end justify-between gap-6 mb-8">
                            <div>
                                <h2 class="text-2xl md:text-4xl font-extrabold">Villa & Glamping</h2>
                                <p class="text-slate-600 mt-2">
                                    Pilih properti favorit dan cek ketersediaan untuk tanggal yang kamu inginkan.
                                </p>
                            </div>

                            {{-- tombol ke katalog tamu --}}
                            <a href="{{ route('katalog.index') }}"
                            class="hidden md:inline-flex items-center gap-2 text-sky-600 font-semibold">
                                Lihat ketersediaan →
                            </a>
                        </div>

                        @if($featuredPropertis->isEmpty())
                            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center text-slate-500">
                                Belum ada properti yang tersedia.
                            </div>
                        @else
                            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr">
                                @foreach($featuredPropertis as $p)
                                    @php
                                        $statusColor = match ($p->status ?? 'tersedia') {
                                            'tersedia'       => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                            'tidak_tersedia' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                            default          => 'bg-slate-50 text-slate-700 ring-slate-200',
                                        };

                                        $isUnavailable = ($p->status === 'tidak_tersedia');

                                        // Reservasi aktif untuk properti ini (sudah di-load di controller)
                                        $reservations = $p->reservasis ?? collect();

                                        // Hitung tanggal-tanggal yang terisi (YYYY-MM-DD => true)
                                        $bookedDates = [];
                                        foreach ($reservations as $r) {
                                            if (! $r->tgl_checkin || ! $r->tgl_checkout) continue;

                                            $cursor = $r->tgl_checkin->copy();
                                            while ($cursor->lt($r->tgl_checkout)) {
                                                $bookedDates[$cursor->toDateString()] = true;
                                                $cursor->addDay();
                                            }
                                        }

                                        // WhatsApp resepsionis untuk katalog / properti ini
                                        $waNumber   = '6285723100499';
                                        $waMessage  = "Halo, saya ingin menanyakan informasi/katalog terkait properti di Sindang Restu.\n\n"
                                            ."Nama Properti: {$p->nama_properti}\n"
                                            ."Kode Properti: {$p->kode_properti}\n\n"
                                            ."Mohon info ketersediaan, fasilitas, dan detail lainnya.";
                                        $waLinkProp = "https://wa.me/{$waNumber}?text=" . urlencode($waMessage);
                                    @endphp

                                    <article class="bg-white rounded-2xl overflow-hidden shadow border border-slate-100 h-full flex flex-col">
                                        @if(!empty($p->gambar_properti))
                                            <img src="{{ asset('storage/'.$p->gambar_properti) }}"
                                                alt="{{ $p->nama_properti }}"
                                                class="w-full aspect-[4/3] object-cover" />
                                        @else
                                            <div class="w-full aspect-[4/3] bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                                Tidak ada gambar
                                            </div>
                                        @endif

                                        <div class="p-5 flex-1 flex flex-col gap-3">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    <div class="text-xs text-slate-400">#{{ $p->kode_properti }}</div>
                                                    <h3 class="font-bold text-lg text-slate-900">
                                                        {{ $p->nama_properti }}
                                                    </h3>
                                                    <p class="text-xs text-slate-500">
                                                        Tipe: {{ $p->tipe_properti }}
                                                    </p>
                                                </div>

                                                <span class="inline-flex items-center rounded-full px-2 py-1 text-[11px] font-semibold ring-1 {{ $statusColor }}">
                                                    {{ ucfirst(str_replace('_',' ',$p->status ?? 'tersedia')) }}
                                                </span>
                                            </div>

                                            @if(!empty($p->deskripsi_properti))
                                                <p class="text-sm text-slate-600 line-clamp-3">
                                                    {{ $p->deskripsi_properti }}
                                                </p>
                                            @endif

                                            <div class="text-xs text-slate-500 space-y-1 mt-1">
                                                <div>
                                                    <span class="font-semibold text-slate-700">Tarif:</span>
                                                    <span class="ml-1">
                                                        Weekday Rp{{ number_format($p->tarif_weekday,0,',','.') }}
                                                    </span>
                                                    <span class="mx-1 text-slate-400">•</span>
                                                    <span>
                                                        Weekend Rp{{ number_format($p->tarif_weekend,0,',','.') }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="font-semibold text-slate-700">Unit:</span>
                                                    <span class="ml-1">{{ $p->jumlah_unit }} /</span>
                                                    <span class="font-semibold text-slate-700">Kapasitas:</span>
                                                    <span class="ml-1">{{ $p->kapasitas }} tamu</span>
                                                </div>
                                            </div>

                                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                                @if(! $isUnavailable)
                                                    <div class="flex items-center gap-2">
                                                        {{-- Lihat jadwal dalam modal --}}
                                                        <button type="button"
                                                                @click="openId = {{ $p->id }}"
                                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                                                <path d="M16 2v4M8 2v4M3 10h18" />
                                                            </svg>
                                                            Lihat Jadwal
                                                        </button>

                                                        {{-- Chat resepsionis terkait katalog / properti ini --}}
                                                        <a href="{{ $waLinkProp }}"
                                                        target="_blank"
                                                        rel="noopener"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path d="M16.8 7.2A5.5 5.5 0 0 0 12 5a5.5 5.5 0 0 0-4.8 8.1L7 17l3.1-.8A5.5 5.5 0 0 0 12 17.5h.1a5.5 5.5 0 0 0 4.7-8.3z"/>
                                                                <path d="M10.5 10.5c.2.6.9 1.3 1.5 1.6.3.2.7.3 1 .2l.8-.4c.2-.1.4 0 .5.2l.5.9" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                            Hubungi
                                                        </a>
                                                    </div>

                                                    {{-- buat reservasi, bawa properti_id (user di dashboard = sudah login tamu) --}}
                                                    <a href="{{ route('tamu.reservasi.create', ['properti_id' => $p->id]) }}"
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#118EEE] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#0D64B8]">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                        Buat Reservasi
                                                    </a>
                                                @else
                                                    <p class="text-xs font-semibold text-rose-600">
                                                        Properti ini saat ini tidak tersedia untuk reservasi.
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- MODAL KALENDER UNTUK PROPERTI INI (hanya jika tersedia) --}}
                                        @if(! $isUnavailable)
                                            <div
                                                x-show="openId === {{ $p->id }}"
                                                x-transition.opacity
                                                class="fixed inset-0 z-40 flex items-center justify-center bg-black/40"
                                            >
                                                <div
                                                    x-data="propCalendar(@js($bookedDates))"
                                                    @click.away="openId = null"
                                                    class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl max-w-2xl w-full mx-4 overflow-hidden border border-slate-100 dark:border-slate-800"
                                                >
                                                    <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-800">
                                                        <div class="flex items-center gap-3">
                                                            <button
                                                                type="button"
                                                                @click.stop="prevMonth()"
                                                                class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                                                            >
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                            </button>
                                                            <div>
                                                                <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                                                    Jadwal {{ $p->nama_properti }} ({{ $p->kode_properti }})
                                                                </div>
                                                                <div class="text-xs text-slate-500" x-text="monthLabel"></div>
                                                            </div>
                                                            <button
                                                                type="button"
                                                                @click.stop="nextMonth()"
                                                                class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                                                            >
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <button
                                                            @click="openId = null"
                                                            class="h-8 w-8 inline-flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                                                            aria-label="Close"
                                                        >
                                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <div class="px-4 pt-3 pb-4">
                                                        <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                                                            <div class="flex items-center gap-3">
                                                                <span class="inline-flex items-center gap-1">
                                                                    <span class="inline-block h-3 w-3 rounded bg-rose-500"></span>
                                                                    <span>Terisi</span>
                                                                </span>
                                                                <span class="inline-flex items-center gap-1">
                                                                    <span class="inline-block h-3 w-3 rounded bg-emerald-50 border border-emerald-300"></span>
                                                                    <span>Hari ini</span>
                                                                </span>
                                                                <span class="inline-flex items-center gap-1">
                                                                    <span class="inline-block h-3 w-3 rounded bg-slate-300"></span>
                                                                    <span>Tanggal berlalu</span>
                                                                </span>
                                                            </div>
                                                        </div>

                                                        {{-- Header hari --}}
                                                        <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-slate-500 border-b border-slate-200 pb-2 mb-2">
                                                            @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dow)
                                                                <div>{{ $dow }}</div>
                                                            @endforeach
                                                        </div>

                                                        {{-- Kalender (7 kolom per minggu) --}}
                                                        <div class="grid grid-cols-7 gap-y-2 text-sm">
                                                            <template x-for="(week, wi) in weeks" :key="wi">
                                                                <div class="contents">
                                                                    <template x-for="(day, di) in week" :key="day.dateStr + '-' + di">
                                                                        <div class="flex items-center justify-center">
                                                                            <div
                                                                                class="mx-auto flex h-9 w-9 items-center justify-center rounded-full border text-xs"
                                                                                :class="[
                                                                                    !day.isCurrentMonth ? 'opacity-40 text-slate-400' : '',
                                                                                    day.isBooked ? 'bg-rose-500 text-white border-rose-500 font-semibold' : '',
                                                                                    !day.isBooked && day.isToday ? 'bg-emerald-50 border-emerald-300 text-emerald-700 font-semibold' : '',
                                                                                    !day.isBooked && !day.isToday && day.isPast ? 'text-slate-400 border-transparent' : '',
                                                                                    !day.isBooked && !day.isToday && !day.isPast ? 'text-slate-600 border-transparent hover:bg-slate-100 dark:hover:bg-slate-800' : '',
                                                                                ]"
                                                                                x-text="day.day"
                                                                            ></div>
                                                                        </div>
                                                                    </template>
                                                                </div>
                                                            </template>
                                                        </div>

                                                        <div class="mt-4 text-right">
                                                            <a href="{{ route('tamu.reservasi.create', ['properti_id' => $p->id]) }}"
                                                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#118EEE] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#0D64B8]">
                                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                                Buat Reservasi di Properti Ini
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @endif

                        {{-- tombol "Lihat ketersediaan" versi mobile --}}
                        <div class="mt-8 md:hidden">
                            <a href="{{ route('katalog.index') }}"
                            class="inline-flex items-center justify-center w-full rounded-xl border border-sky-500 text-sky-600 font-semibold py-2">
                                Lihat semua properti
                            </a>
                        </div>
                    </div>
                </section>
            @endrole


            <!-- Amenities -->
            <section id="amenities" class="py-16 md:py-24">
                <div class="container mx-auto px-4">

                    <!-- Judul Utama -->
                    <h2 class="text-2xl md:text-4xl font-extrabold text-center">
                        Fasilitas Unggulan
                    </h2>
                    <p class="text-slate-600 text-center mt-2">
                        Fasilitas terbaik untuk pengalaman menginap yang nyaman & berkesan.
                    </p>

                    <!-- Fasilitas Umum -->
                    <div class="mt-16">
                        <h3 class="text-xl font-bold text-center mb-8">Fasilitas Umum</h3>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-sky-100 grid place-items-center">
                                    🔥
                                </div>
                                <h4 class="mt-4 font-bold">Area Api Unggun</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Area berkumpul hangat di malam hari.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-sky-100 grid place-items-center">
                                    🍖
                                </div>
                                <h4 class="mt-4 font-bold">BBQ & Gathering Area</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Cocok untuk acara keluarga & teman.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-sky-100 grid place-items-center">
                                    🚗
                                </div>
                                <h4 class="mt-4 font-bold">Parkir Privat</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Area parkir luas & aman.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Fasilitas Villa -->
                    <div class="mt-20">
                        <h3 class="text-xl font-bold text-center mb-8">Fasilitas Villa</h3>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 grid place-items-center">
                                    🏊
                                </div>
                                <h4 class="mt-4 font-bold">Private Pool</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Kolam renang eksklusif untuk tamu villa.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 grid place-items-center">
                                    🌄
                                </div>
                                <h4 class="mt-4 font-bold">Private Terrace</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Area santai dengan pemandangan alam.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 grid place-items-center">
                                    🛋️
                                </div>
                                <h4 class="mt-4 font-bold">Living Area Luas</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Ruang berkumpul nyaman & privat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Fasilitas Glamping -->
                    <div class="mt-20">
                        <h3 class="text-xl font-bold text-center mb-8">Fasilitas Glamping</h3>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-amber-100 grid place-items-center">
                                    🎪
                                </div>
                                <h4 class="mt-4 font-bold">Luxury Tent</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Tenda nyaman dengan konsep alam.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-amber-100 grid place-items-center">
                                    🌲
                                </div>
                                <h4 class="mt-4 font-bold">Nature View Area</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Panorama alam langsung dari tenda.
                                </p>
                            </div>

                            <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition text-center">
                                <div class="w-12 h-12 mx-auto rounded-xl bg-amber-100 grid place-items-center">
                                    🔌
                                </div>
                                <h4 class="mt-4 font-bold">Listrik & Lampu Outdoor</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Tetap nyaman meski di alam terbuka.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            <!-- Gallery -->
            <section id="gallery" class="py-16 md:py-24 bg-slate-50">
                <div class="container mx-auto px-4">
                    <div class="flex items-end justify-between gap-6 mb-8">
                        <div>
                            <h2 class="text-2xl md:text-4xl font-extrabold">Galeri</h2>
                            <p class="text-slate-600 mt-2">Sekilas suasana Sindang Restu.</p>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://images.getaroom-cdn.com/image/upload/s--gbFKoVld--/c_limit,e_improve,fl_lossy.immutable_cache,h_460,q_auto:good,w_460/v1725341891/78bd2709e8fb1875f4736d4fea2f17bf90b44826?_a=BACAEuDL&atc=e7cd1cfa" alt="Halaman & taman" />
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://content.skyscnr.com/available/2116947739/2116947739_WxH.jpg" alt="Pemandangan alam" />
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/492670711.jpg?k=def95670a7efc8c20234252c77b6ec22b64a491b43c31f30ae5555e6645ef4c6&o=" alt="Area glamping" />
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/492693997.jpg?k=9554780a1cc53d7fe51993097764933729763e873a6caec713b4e4d191b61b1e&o=" alt="Interior villa" />
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://lbcdn.airpaz.com/hotelimages/293236/alfa-resort-hotel-and-conference-e806d31775b3948c6020f634b8f02511.jpg" alt="Api unggun" />
                        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://s-light.tiket.photos/t/01E25EBZS3W0FY9GTG6C42E1SE/t_htl-dskt/tix-hotel/images-web/2024/09/07/0b8d9490-d93e-464e-a238-a21cf3834008-1725676512528-c43df402a825b8c7cbc45febb0a0f9af.jpg" alt="Gazebo & outdoor" />
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section id="location" class="py-16 md:py-24 bg-slate-50">
                <div class="container mx-auto px-4">
                    <div class="grid lg:grid-cols-2 gap-8 items-center">
                        <div>
                            <h2 class="text-2xl md:text-4xl font-extrabold">Lokasi</h2>
                            <p class="mt-2 text-slate-600">
                                Management Office Sindang Restu Villa — klik peta untuk rute terbaik.
                            </p>
                            <ul class="mt-4 text-slate-700 space-y-2">
                                <li>• Parkir Aman</li>
                                <li>• Antar-jemput Ke Penginapan</li>
                                <li>• Transport lokal on-demand</li>
                            </ul>
                        </div>
                        <div class="rounded-2xl overflow-hidden border border-slate-200">
                            <iframe title="Map" src="https://maps.google.com/maps?q=-6.7042436,107.0493604&hl=id&z=19&output=embed" class="w-full h-[400px]"></iframe>
                            <div class="p-4 bg-white flex flex-wrap gap-3 items-center justify-between">
                                <span class="text-sm text-slate-600">Management Office Sindang Restu Villa</span>
                                <a target="_blank" rel="noopener"
                                   href="https://www.google.com/maps/place/Management+Office+Sindang+Restu+Villa/@-6.7042436,107.0493604,88m/data=!3m1!1e3!4m9!3m8!1s0x2e69b363aaace619:0xed2306099a83d77e!5m2!4m1!1i2!8m2!3d-6.704231!4d107.0493503!16s%2Fg%2F11hkcnp2s_?entry=ttu"
                                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                                    Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="py-16">
                <div class="container mx-auto px-4">
                    <div class="bg-gradient-to-r from-sky-600 to-sky-700 text-white rounded-2xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div>
                            <h3 class="text-2xl md:text-3xl font-extrabold">Siap untuk menginap?</h3>
                            <p class="text-white/90 mt-1">
                                Pesan langsung untuk mendapatkan harga terbaik dan benefit eksklusif.
                            </p>
                        </div>
                        <a href="katalog" class="inline-flex items-center bg-white text-sky-700 font-semibold px-6 py-3 rounded-xl">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="border-t border-slate-200 py-10">
                <div class="container mx-auto px-4 grid md:grid-cols-3 gap-8 text-sm">
                    {{-- Brand / Deskripsi --}}
                    <div>
                        <div class="flex items-center gap-2 font-extrabold text-lg">
                            <span class="inline-block w-7 h-7 rounded-xl bg-sky-600"></span>
                            Sindang Restu
                        </div>
                        <p class="mt-3 text-slate-600">
                            Villa & glamping bernuansa alam untuk liburan tenang bersama keluarga dan teman.
                        </p>
                    </div>

                    {{-- Navigasi --}}
                    <div>
                        <p class="font-semibold">Navigasi</p>
                        <ul class="mt-3 space-y-2 text-slate-600">
                            <li>
                                <a href="{{ route('dashboard') }}"
                                class="hover:text-sky-700">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.index') }}"
                                class="hover:text-sky-700">
                                    Katalog
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('tamu.riwayat.index') }}"
                                class="hover:text-sky-700">
                                    Riwayat Reservasi
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Kontak --}}
                    <div>
                        <p class="font-semibold">Kontak</p>
                        <ul class="mt-3 space-y-2 text-slate-600">
                            {{-- WhatsApp resepsionis --}}
                            <li>
                                <a href="https://wa.me/6285723100499"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-sky-700">
                                    WA Resepsionis: <span class="font-medium">+62 857-2310-0499</span>
                                </a>
                            </li>

                            {{-- Instagram --}}
                            <li>
                                <a href="https://instagram.com/villapuncak12"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-sky-700">
                                    Instagram: <span class="font-medium">@villapuncak12</span>
                                </a>
                            </li>

                            {{-- TikTok --}}
                            <li>
                                <a href="https://www.tiktok.com/@villapuncak12"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-sky-700">
                                    TikTok: <span class="font-medium">@villapuncak12</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-8 text-center text-xs text-slate-500">
                    © <span x-data="{ year: new Date().getFullYear() }" x-text="year"></span>
                    Sindang Restu. All rights reserved.
                </div>
            </footer>

        </div>
    @endhasanyrole
</x-app-layout>
<script>
    function propCalendar(bookedDates) {
        const toYMD = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        return {
            month: new Date(),
            booked: bookedDates || {},

            get monthLabel() {
                return this.month.toLocaleString('id-ID', {
                    month: 'long',
                    year: 'numeric',
                });
            },

            get weeks() {
                const startOfMonth = new Date(this.month.getFullYear(), this.month.getMonth(), 1);
                const endOfMonth   = new Date(this.month.getFullYear(), this.month.getMonth() + 1, 0);

                const start = new Date(startOfMonth);
                const day = start.getDay(); // 0=Min,1=Sen,...6=Sab
                const diffToMonday = (day === 0 ? -6 : 1 - day);
                start.setDate(start.getDate() + diffToMonday);

                const end = new Date(endOfMonth);
                const endDay = end.getDay();
                const diffToSunday = (endDay === 0 ? 0 : 7 - endDay);
                end.setDate(end.getDate() + diffToSunday);

                const today     = new Date();
                const todayStr  = toYMD(today);

                const weeks = [];
                let cur = new Date(start);
                let w   = [];

                while (cur <= end) {
                    const dateStr        = toYMD(cur);
                    const isCurrentMonth = cur.getMonth() === this.month.getMonth();
                    const isBooked       = !!this.booked[dateStr];
                    const isToday        = !isBooked && (dateStr === todayStr);
                    const isPast         = dateStr < todayStr;

                    w.push({
                        day: cur.getDate(),
                        dateStr,
                        isCurrentMonth,
                        isBooked,
                        isToday,
                        isPast,
                    });

                    if (w.length === 7) {
                        weeks.push(w);
                        w = [];
                    }

                    cur.setDate(cur.getDate() + 1);
                }

                if (w.length) weeks.push(w);

                return weeks;
            },

            nextMonth() {
                this.month = new Date(this.month.getFullYear(), this.month.getMonth() + 1, 1);
            },

            prevMonth() {
                this.month = new Date(this.month.getFullYear(), this.month.getMonth() - 1, 1);
            },
        }
    }
</script>
