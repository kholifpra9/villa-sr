{{-- resources/views/dashboard/staff.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                    Dashboard Staf & Supervisor
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan operasional hari ini untuk resepsionis dan supervisor.
                </p>
            </div>

            <div class="text-right text-xs text-slate-500">
                <div>{{ now()->translatedFormat('l, d M Y') }}</div>
                <div class="mt-1 inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 dark:bg-slate-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span>Aktif sebagai staf / supervisor</span>
                </div>
            </div>
        </div>
    </x-slot>

    @role('supervisor|resepsionis')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- TOP CARDS: ringkasan cepat --}}
            <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-4">
                {{-- Total reservasi --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Total Reservasi</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-800 dark:text-slate-50">
                                {{ number_format($totalReservasi) }}
                            </p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                            <svg class="h-5 w-5 text-slate-700 dark:text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M4 9h16M4 15h10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10 5 7 9l3 4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Seluruh reservasi yang tercatat di sistem.
                    </p>
                </div>

                {{-- Reservasi hari ini --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Check-in Hari Ini</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-800 dark:text-slate-50">
                                {{ number_format($totalReservasiHariIni) }}
                            </p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12h9m0 0-3-3m3 3-3 3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4 5h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Jumlah tamu yang dijadwalkan check-in pada hari ini.
                    </p>
                </div>

                {{-- Pending konfirmasi --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Menunggu Konfirmasi</p>
                            <p class="mt-2 text-2xl font-semibold text-amber-700 dark:text-amber-300">
                                {{ number_format($totalPending) }}
                            </p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center">
                            <svg class="h-5 w-5 text-amber-600 dark:text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 8v4m0 4h.01" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Reservasi berstatus <span class="font-semibold">pending</span> yang perlu tindak lanjut.
                    </p>
                </div>

                {{-- Sedang check-in --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Sedang Menginap</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-800 dark:text-slate-50">
                                {{ number_format($totalCheckinSaatIni) }}
                            </p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                            <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 10h18M5 21h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4 10V7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Unit yang sedang terisi dengan status <span class="font-semibold">check-in</span>.
                    </p>
                </div>
            </div>

            {{-- SECOND ROW CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Properti tersedia --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Properti Tersedia</p>
                            <p class="mt-2 text-2xl font-semibold text-emerald-700 dark:text-emerald-300">
                                {{ number_format($totalPropertiTersedia) }}
                            </p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 11.5 12 4l9 7.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 10v10h14V10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Properti dengan status <span class="font-semibold">tersedia</span> untuk disewakan.
                    </p>
                </div>

                {{-- Pendapatan bulan ini --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pendapatan Bulan Ini</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-800 dark:text-slate-50">
                        Rp{{ number_format($totalPendapatanBulanIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Total dari pembayaran yang sudah <span class="font-semibold">terverifikasi & lunas</span>.
                    </p>
                </div>

                {{-- Sisa DP outstanding --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Sisa DP Belum Lunas</p>
                    <p class="mt-2 text-2xl font-semibold text-rose-700 dark:text-rose-300">
                        Rp{{ number_format($totalDpOutstanding, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-[11px] text-slate-500">
                        Akumulasi sisa pembayaran dari reservasi dengan <span class="font-semibold">metode DP</span>
                        yang sudah terverifikasi namun belum dilunasi.
                    </p>
                </div>
            </div>

            {{-- BOTTOM SECTION: 3 kolom --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Kolom 1: Reservasi akan check-in --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-sm text-slate-800 dark:text-slate-100">
                                Jadwal Check-in Mendatang
                            </p>
                            <p class="text-[11px] text-slate-500">
                                5 reservasi terdekat yang akan datang.
                            </p>
                        </div>
                    </div>
                    <div class="p-4">
                        @if($reservasiAkanCheckin->isEmpty())
                            <p class="text-sm text-slate-500">Belum ada jadwal check-in mendatang.</p>
                        @else
                            <div class="space-y-3 text-sm">
                                @foreach($reservasiAkanCheckin as $res)
                                    <div class="flex items-start justify-between border-b border-dashed border-slate-100 dark:border-slate-800 last:border-0 pb-3 last:pb-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-50">
                                                {{ $res->nama_tamu_display }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-0.5">
                                                {{ $res->properti->nama_properti ?? '-' }}
                                                • {{ $res->tgl_checkin->format('d M Y') }}
                                                → {{ $res->tgl_checkout->format('d M Y') }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                Tamu: {{ $res->jumlah_tamu }} • Malam: {{ $res->jumlah_malam }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold
                                                @class([
                                                    'bg-emerald-50 text-emerald-700' => $res->status === 'confirmed',
                                                    'bg-amber-50 text-amber-700' => $res->status === 'pending',
                                                    'bg-slate-100 text-slate-700' => !in_array($res->status, ['pending','confirmed']),
                                                ])">
                                                {{ ucfirst($res->status) }}
                                            </span>
                                            <p class="mt-1 text-[11px] text-slate-500">
                                                Tagihan: Rp{{ number_format($res->total_tagihan, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kolom 2: Pembayaran menunggu verifikasi --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-sm text-slate-800 dark:text-slate-100">
                                Pembayaran Menunggu Verifikasi
                            </p>
                            <p class="text-[11px] text-slate-500">
                                5 pembayaran terbaru berstatus <span class="font-semibold">menunggu</span>.
                            </p>
                        </div>
                    </div>
                    <div class="p-4">
                        @if($pembayaranMenunggu->isEmpty())
                            <p class="text-sm text-slate-500">Tidak ada pembayaran yang menunggu verifikasi.</p>
                        @else
                            <div class="space-y-3 text-sm">
                                @foreach($pembayaranMenunggu as $pb)
                                    @php
                                        $res = $pb->reservasi;
                                        $properti = $res?->properti;
                                    @endphp
                                    <div class="flex items-start justify-between border-b border-dashed border-slate-100 dark:border-slate-800 last:border-0 pb-3 last:pb-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-50">
                                                {{ $res?->nama_tamu_display ?? '- Tamu -' }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-0.5">
                                                Reservasi #{{ $res?->id ?? '-' }}
                                                @if($properti)
                                                    • {{ $properti->nama_properti }}
                                                @endif
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                Metode: {{ ucwords(str_replace('_',' ', $pb->metode)) }}
                                                • Status Lunas: {{ ucfirst($pb->status_lunas) }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                                Rp{{ number_format($pb->total_bayar, 0, ',', '.') }}
                                            </p>
                                            <p class="mt-1 text-[11px] text-slate-500">
                                                {{ $pb->tgl_bayar?->format('d M Y') ?? 'Tanggal belum diisi' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kolom 3: Layanan tambahan terlaris --}}
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-2xl shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-sm text-slate-800 dark:text-slate-100">
                                Layanan Tambahan Terlaris
                            </p>
                            <p class="text-[11px] text-slate-500">
                                Berdasarkan jumlah terjual dari layanan tambahan.
                            </p>
                        </div>
                    </div>
                    <div class="p-4">
                        @if($layananTerlaris->isEmpty())
                            <p class="text-sm text-slate-500">Belum ada layanan tambahan yang dipesan.</p>
                        @else
                            <div class="space-y-3 text-sm">
                                @foreach($layananTerlaris as $lt)
                                    <div class="flex items-center justify-between border-b border-dashed border-slate-100 dark:border-slate-800 last:border-0 pb-3 last:pb-0">
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-50">
                                                {{ $lt->nama_layanan }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                Tarif: Rp{{ number_format($lt->tarif_layanan, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-slate-500">
                                                Terjual:
                                                <span class="font-semibold">
                                                    {{ number_format($lt->total_terjual ?? 0) }}
                                                </span>
                                            </p>
                                            <p class="text-[11px] text-slate-400">
                                                Pendapatan:
                                                <span class="font-semibold">
                                                    Rp{{ number_format($lt->total_revenue ?? 0, 0, ',', '.') }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
    @else
        <div class="py-10">
            <div class="max-w-3xl mx-auto text-center text-slate-500">
                Dashboard ini hanya dapat diakses oleh pengguna dengan peran
                <span class="font-semibold">supervisor</span> atau <span class="font-semibold">resepsionis</span>.
            </div>
        </div>
    @endrole
</x-app-layout>
