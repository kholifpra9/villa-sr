@php
    use Carbon\Carbon;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                    Buat Reservasi Baru
                </h2>
                <p class="text-sm text-slate-500">
                    Staf resepsionis / supervisor dapat membuat reservasi atas nama tamu.
                </p>
            </div>

            <a href="{{ route('reservasis.propertis') ?? '#' }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Kembali ke daftar properti
            </a>
        </div>
    </x-slot>

    <div class="py-6"
         x-data="reservasiForm(
            @js($bookedDates),
            {{ (float) $properti->tarif_weekday }},
            {{ (float) $properti->tarif_weekend }},
            {{ (int) $properti->kapasitas }},
            @js($layananTambahans ?? []),
            @js(old('layanan', []))
         )"
         x-init="init()"
    >
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <x-alert.success>{{ session('success') }}</x-alert.success>
            @endif

            @if($errors->any())
                <x-alert.danger>
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </x-alert.danger>
            @endif

            {{-- Card info properti --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row">
                    @if(!empty($properti->gambar_properti))
                        <div class="sm:w-1/3">
                            <img src="{{ asset('storage/'.$properti->gambar_properti) }}"
                                 alt="{{ $properti->nama_properti }}"
                                 class="h-40 w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1 p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <div class="text-xs text-slate-400">#{{ $properti->kode_properti }}</div>
                                <h3 class="font-semibold text-slate-800 dark:text-slate-100 text-lg">
                                    {{ $properti->nama_properti }}
                                </h3>
                                <div class="text-xs text-slate-500">
                                    Tipe: {{ $properti->tipe_properti }}
                                </div>
                            </div>
                            <div class="text-right text-xs text-slate-500">
                                <div>Kapasitas: <span class="font-semibold">{{ $properti->kapasitas }}</span> orang</div>
                                <div>Unit: <span class="font-semibold">{{ $properti->jumlah_unit }}</span></div>
                            </div>
                        </div>

                        @if($properti->deskripsi_properti)
                            <p class="text-xs text-slate-500">
                                {{ $properti->deskripsi_properti }}
                            </p>
                        @endif

                        <div class="text-xs text-slate-500 space-y-1">
                            <div>
                                <span class="font-semibold text-slate-700">Tarif:</span>
                                <span class="ml-1">
                                    Weekday Rp{{ number_format($properti->tarif_weekday,0,',','.') }}
                                </span>
                                <span class="mx-1 text-slate-400">•</span>
                                <span>
                                    Weekend Rp{{ number_format($properti->tarif_weekend,0,',','.') }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500">
                                Pemesanan dibuat oleh: <span class="font-semibold">{{ $staff->name }}</span>
                                <span class="text-slate-400">(staf)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form + kalender --}}
            <form action="{{ route('reservasis.staff.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="properti_id" value="{{ $properti->id }}">

                {{-- 2 kolom utama: kiri (kalender), kanan (tamu + layanan) --}}
                <div class="grid gap-4 lg:grid-cols-2 items-start">
                    {{-- Kolom kiri: kalender & tanggal --}}
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-4">
                        <div class="mt-3" x-show="showCalendar" x-cloak>
                            {{-- NAV BULAN --}}
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="prevMonth()"
                                        class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-100" x-text="monthLabel"></div>
                                    <button
                                        type="button"
                                        @click="nextMonth()"
                                        class="inline-flex items-center justify-center h-8 w-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="resetDates()"
                                        class="text-[11px] text-rose-500 hover:underline"
                                    >
                                        Reset tanggal
                                    </button>
                                    <button
                                        type="button"
                                        @click="goToday()"
                                        class="text-[11px] text-slate-500 hover:underline"
                                    >
                                        Bulan ini
                                    </button>
                                </div>
                            </div>

                            {{-- LEGEND --}}
                            <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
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
                                    <span class="inline-flex items-center gap-1">
                                        <span class="inline-block h-3 w-3 rounded bg-sky-500 border border-sky-500"></span>
                                        <span>Tanggal terpilih</span>
                                    </span>
                                </div>

                                <button type="button"
                                        @click="showCalendar = false"
                                        class="text-[11px] text-slate-500 hover:underline">
                                    Tutup kalender
                                </button>
                            </div>

                            {{-- Header hari --}}
                            <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-slate-500 border-b border-slate-200 pb-2 mb-2">
                                @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dow)
                                    <div>{{ $dow }}</div>
                                @endforeach
                            </div>

                            {{-- Kalender --}}
                            <div class="grid grid-cols-7 gap-y-2 text-sm">
                                <template x-for="(week, wi) in weeks" :key="wi">
                                    <div class="contents">
                                        <template x-for="(day, di) in week" :key="day.dateStr + '-' + di">
                                            <div class="flex items-center justify-center">
                                                <button
                                                    type="button"
                                                    @click="selectDay(day)"
                                                    class="mx-auto flex h-9 w-9 items-center justify-center rounded-full text-xs"
                                                    :class="day.classes"
                                                    x-text="day.day"
                                                ></button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Input tanggal & jumlah malam --}}
                        <div class="mt-4 grid sm:grid-cols-3 gap-3 text-sm">
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Check-in</label>
                                <input
                                    type="text"
                                    name="tgl_checkin"
                                    x-model="tgl_checkin"
                                    readonly
                                    @click="showCalendar = true"
                                    class="mt-1 block w-full rounded-xl border-slate-300 text-xs bg-slate-50 cursor-pointer focus:border-[#118EEE] focus:ring-[#118EEE]"
                                    placeholder="Pilih dari kalender"
                                >
                            </div>
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Check-out</label>
                                <input
                                    type="text"
                                    name="tgl_checkout"
                                    x-model="tgl_checkout"
                                    readonly
                                    @click="showCalendar = true"
                                    class="mt-1 block w-full rounded-xl border-slate-300 text-xs bg-slate-50 cursor-pointer focus:border-[#118EEE] focus:ring-[#118EEE]"
                                    placeholder="Pilih dari kalender"
                                >
                            </div>
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Jumlah Malam</label>
                                <input
                                    type="number"
                                    name="jumlah_malam"
                                    x-model="jumlah_malam"
                                    readonly
                                    class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 text-xs"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan: tamu & layanan tambahan --}}
                    <div class="space-y-4">

                        {{-- Info pemesan & tamu --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-4 space-y-3 text-sm">
                            <div>
                                <div class="text-xs text-slate-500 mb-1">Pemesanan oleh</div>
                                <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    {{ $staff->name }}
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    Otomatis tercatat sebagai staf pembuat reservasi.
                                </div>
                            </div>

                            <div class="border-t border-dashed border-slate-200 pt-3 mt-2 space-y-2">
                                <div class="text-xs text-slate-500 font-semibold">
                                    Data Tamu
                                </div>

                                <div class="flex items-center gap-4 text-xs">
                                    <label class="inline-flex items-center gap-1.5">
                                        <input type="radio" name="tamu_mode" value="terdaftar"
                                            class="rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                            {{ old('tamu_mode', 'terdaftar') === 'terdaftar' ? 'checked' : '' }}
                                            x-model="tamu_mode">
                                        <span>Tamu sudah terdaftar</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5">
                                        <input type="radio" name="tamu_mode" value="baru"
                                            class="rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                            {{ old('tamu_mode') === 'baru' ? 'checked' : '' }}
                                            x-model="tamu_mode">
                                        <span>Tamu baru (belum punya akun)</span>
                                    </label>
                                </div>

                                {{-- pilih tamu terdaftar --}}
                                <div x-show="tamu_mode === 'terdaftar'" x-cloak>
                                    <label class="block text-xs text-slate-500 mb-1 mt-2">Pilih Tamu Terdaftar</label>
                                    <select name="tamu_user_id"
                                            class="mt-1 block w-full rounded-xl border-slate-300 text-xs focus:border-[#118EEE] focus:ring-[#118EEE]">
                                        <option value="">-- pilih tamu --</option>
                                        @foreach($tamuOptions as $t)
                                            <option value="{{ $t->id }}" @selected(old('tamu_user_id') == $t->id)>
                                                {{ $t->name }} ({{ $t->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- nama tamu baru --}}
                                <div x-show="tamu_mode === 'baru'" x-cloak>
                                    <label class="block text-xs text-slate-500 mb-1 mt-2">Nama Tamu</label>
                                    <x-text-input name="nama_tamu"
                                                class="w-full"
                                                placeholder="Nama tamu yang menginap"
                                                value="{{ old('nama_tamu') }}" />
                                    <p class="mt-1 text-[11px] text-slate-500">
                                        Tamu belum terdaftar, pemesanan memakai akun staf ini.
                                    </p>
                                </div>
                            </div>

                            <div class="border-t border-dashed border-slate-200 pt-3 mt-2 grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Jumlah Tamu</label>
                                    <input type="number" min="1"
                                        name="jumlah_tamu"
                                        x-model.number="jumlah_tamu"
                                        class="mt-1 block w-full rounded-xl border-slate-300 text-xs focus:border-[#118EEE] focus:ring-[#118EEE]">
                                    <p class="mt-1 text-[11px] text-slate-500">
                                        Kapasitas standar: {{ $properti->kapasitas }} orang.
                                    </p>
                                </div>
                                <div class="text-xs text-slate-500">
                                    <div class="mb-1 font-semibold">Kelebihan tamu</div>
                                    <div x-show="extra_guest_count > 0" x-cloak>
                                        <span x-text="extra_guest_count"></span> orang × Rp10.000
                                    </div>
                                    <div x-show="extra_guest_count <= 0" x-cloak>
                                        Tidak ada kelebihan tamu.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Layanan tambahan --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-4 text-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-slate-500 font-semibold">
                                    Layanan Tambahan
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    Total layanan: <span class="font-semibold" x-text="formatRupiah(total_layanan)"></span>
                                </div>
                            </div>

                            {{-- Pilih layanan --}}
                            <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                                <div class="flex-1">
                                    <select
                                        x-model="selectedServiceId"
                                        class="mt-1 block w-full rounded-xl border-slate-300 text-xs focus:border-[#118EEE] focus:ring-[#118EEE]"
                                    >
                                        <option value="">-- pilih layanan --</option>
                                        @foreach($layananTambahans ?? [] as $lt)
                                            <option value="{{ $lt->id }}">
                                                {{ $lt->nama_layanan }} (Rp{{ number_format($lt->tarif_layanan,0,',','.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button
                                    type="button"
                                    @click="addSelectedService()"
                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-xl bg-[#118EEE] text-white text-xs font-semibold hover:bg-[#0D64B8]"
                                >
                                    Tambah
                                </button>
                            </div>

                            {{-- List layanan yang sudah dipilih --}}
                            <div class="mt-2 space-y-2" x-show="selectedServices.length > 0" x-cloak>
                                <template x-for="(svc, index) in selectedServices" :key="svc.id">
                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-3 py-2">
                                        <div class="flex-1">
                                            <div class="text-xs font-semibold text-slate-700" x-text="svc.nama"></div>
                                            <div class="text-[11px] text-slate-500">
                                                Tarif: <span x-text="formatRupiah(svc.tarif)"></span>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <div class="flex items-center gap-1">
                                                <button type="button"
                                                        class="h-6 w-6 rounded-lg border border-slate-300 text-xs flex items-center justify-center"
                                                        @click="decQty(index)">
                                                    -
                                                </button>
                                                <input type="number"
                                                    min="1"
                                                    class="w-12 rounded-lg border-slate-300 text-xs text-center focus:border-[#118EEE] focus:ring-[#118EEE]"
                                                    x-model.number="svc.qty">
                                                <button type="button"
                                                        class="h-6 w-6 rounded-lg border border-slate-300 text-xs flex items-center justify-center"
                                                        @click="incQty(index)">
                                                    +
                                                </button>
                                            </div>
                                            <div class="text-xs font-semibold text-slate-700"
                                                x-text="formatRupiah(svc.tarif * (svc.qty || 0))">
                                            </div>
                                            <button
                                                type="button"
                                                class="text-[11px] text-rose-500 hover:underline"
                                                @click="removeService(index)"
                                            >
                                                Hapus
                                            </button>
                                        </div>

                                        {{-- Hidden input untuk backend --}}
                                        <input type="hidden" :name="`layanan[${svc.id}][id]`" :value="svc.id">
                                        <input type="hidden" :name="`layanan[${svc.id}][tarif]`" :value="svc.tarif">
                                        <input type="hidden" :name="`layanan[${svc.id}][jumlah]`" :value="svc.qty || 0">
                                        <input type="hidden" :name="`layanan[${svc.id}][total]`" :value="svc.tarif * (svc.qty || 0)">
                                    </div>
                                </template>
                            </div>

                            <p class="text-[11px] text-slate-500" x-show="selectedServices.length === 0">
                                Belum ada layanan tambahan yang dipilih.
                            </p>

                            {{-- total layanan keseluruhan untuk backend (opsional) --}}
                            <input type="hidden" name="total_layanan" :value="total_layanan">
                        </div>

                    </div> {{-- end kolom kanan --}}
                </div> {{-- end grid --}}

                {{-- Ringkasan biaya full width --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-4 text-sm space-y-2">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="text-xs text-slate-500 font-semibold">
                            Ringkasan Biaya
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Check-in: <span class="font-semibold" x-text="tgl_checkin || '-'"></span>
                            <span class="mx-1">•</span>
                            Check-out: <span class="font-semibold" x-text="tgl_checkout || '-'"></span>
                            <span class="mx-1">•</span>
                            <span x-text="(jumlah_malam || 0) + ' malam'"></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Sewa kamar (<span x-text="jumlah_malam || 0"></span> malam)</span>
                        <span class="font-medium" x-text="formatRupiah(total_dasar)"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Biaya kelebihan tamu</span>
                        <span class="font-medium" x-text="formatRupiah(extra_guest_fee)"></span>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span>Layanan tambahan</span>
                                <span class="font-medium" x-text="formatRupiah(total_layanan)"></span>
                            </div>

                            {{-- detail layanan tambahan di ringkasan --}}
                            <div class="mt-1 space-y-1 text-[11px] text-slate-500" x-show="selectedServices.length > 0" x-cloak>
                                <template x-for="svc in selectedServices" :key="svc.id">
                                    <div class="flex items-center justify-between">
                                        <span x-text="svc.nama + ' × ' + (svc.qty || 0)"></span>
                                        <span x-text="formatRupiah(svc.tarif * (svc.qty || 0))"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 mt-2 border-t border-slate-200">
                        <span class="text-xs text-slate-500">Total reservasi (kamar + kelebihan tamu)</span>
                        <span class="font-semibold" x-text="formatRupiah(grand_total)"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Perkiraan total tagihan (reservasi + layanan)</span>
                        <span class="text-base font-semibold" x-text="formatRupiah(total_semua)"></span>
                    </div>

                    {{-- total_bayar reservasi (SIMPAN DI TABEL RESERVASI) --}}
                    <input type="hidden" name="total_bayar" :value="grand_total">
                    {{-- optional kirim total_semua untuk tabel pembayaran --}}
                    <input type="hidden" name="total_semua" :value="total_semua">
                </div>
                {{-- Metode pembayaran --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-4 text-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-slate-500 font-semibold">
                            Metode Pembayaran
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Total yang akan ditagihkan:
                            <span class="font-semibold" x-text="formatRupiah(total_semua)"></span>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3 text-xs text-slate-600">
                        <label class="flex items-start gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer hover:bg-slate-50">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="bayar_lunas_ditempat"
                                class="mt-0.5 rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                {{ old('metode_pembayaran', 'transfer_lunas') === 'bayar_lunas_ditempat' ? 'checked' : '' }}
                            >
                            <div>
                                <div class="font-semibold text-slate-700">Bayar Lunas di Tempat</div>
                                <div class="text-[11px] text-slate-500">
                                    Tamu membayar seluruh tagihan saat check-in / check-out di resepsionis.
                                </div>
                            </div>
                        </label>

                        <label class="flex items-start gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer hover:bg-slate-50">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="bayar_dp_ditempat"
                                class="mt-0.5 rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                {{ old('metode_pembayaran') === 'bayar_dp_ditempat' ? 'checked' : '' }}
                            >
                            <div>
                                <div class="font-semibold text-slate-700">Bayar DP di Tempat</div>
                                <div class="text-[11px] text-slate-500">
                                    Tamu membayar uang muka di tempat, pelunasan menyusul sesuai kebijakan.
                                </div>
                            </div>
                        </label>

                        <label class="flex items-start gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer hover:bg-slate-50">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="transfer_dp"
                                class="mt-0.5 rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                {{ old('metode_pembayaran') === 'transfer_dp' ? 'checked' : '' }}
                            >
                            <div>
                                <div class="font-semibold text-slate-700">Transfer DP</div>
                                <div class="text-[11px] text-slate-500">
                                    Tamu mengirim uang muka via transfer, bukti pembayaran diunggah kemudian.
                                </div>
                            </div>
                        </label>

                        <label class="flex items-start gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer hover:bg-slate-50">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="transfer_lunas"
                                class="mt-0.5 rounded border-slate-300 text-[#118EEE] focus:ring-[#118EEE]"
                                {{ old('metode_pembayaran', 'transfer_lunas') === 'transfer_lunas' ? 'checked' : '' }}
                            >
                            <div>
                                <div class="font-semibold text-slate-700">Transfer Lunas</div>
                                <div class="text-[11px] text-slate-500">
                                    Tamu melunasi seluruh tagihan melalui transfer bank.
                                </div>
                            </div>
                        </label>
                    </div>

                    @error('metode_pembayaran')
                        <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('reservasis.propertis') ?? '#' }}"
                    class="px-4 py-2 rounded-xl border border-slate-200 text-sm text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="button"
                        @click="openConfirm()"
                        class="px-5 py-2.5 rounded-xl bg-[#118EEE] text-white text-sm font-semibold hover:bg-[#0D64B8]">
                        Simpan Reservasi
                    </button>
                </div>
                <!-- MODAL KONFIRMASI -->
                <div x-show="showConfirm"
                    x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">

                    <div class="bg-white rounded-2xl w-full max-w-md p-5 shadow-lg"
                        @click.outside="showConfirm = false">

                        <h3 class="text-lg font-semibold text-slate-800 mb-2">
                            Konfirmasi Reservasi
                        </h3>

                        <p class="text-sm text-slate-600 mb-3">
                            Apakah Anda yakin ingin melakukan reservasi dengan detail berikut?
                        </p>

                        <div class="text-sm space-y-1 text-slate-700">
                            <div>
                                <span class="font-semibold">Check-in:</span>
                                <span x-text="tgl_checkin"></span>
                            </div>
                            <div>
                                <span class="font-semibold">Check-out:</span>
                                <span x-text="tgl_checkout"></span>
                            </div>
                            <div>
                                <span class="font-semibold">Jumlah malam:</span>
                                <span x-text="jumlah_malam + ' malam'"></span>
                            </div>
                            <div>
                                <span class="font-semibold">Jumlah tamu:</span>
                                <span x-text="jumlah_tamu + ' orang'"></span>
                            </div>
                            <div class="pt-2 border-t mt-2">
                                <span class="font-semibold">Total tagihan:</span>
                                <span class="text-[#118EEE] font-bold"
                                    x-text="formatRupiah(total_semua)">
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-5">
                            <button type="button"
                                    @click="showConfirm = false"
                                    class="px-4 py-2 rounded-xl border text-sm">
                                Batal
                            </button>

                            <button type="button"
                                    @click="submitForm()"
                                    class="px-4 py-2 rounded-xl bg-[#118EEE] text-white text-sm font-semibold">
                                Ya, Pesan Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

{{-- Alpine component --}}
<script>
    function reservasiForm(bookedDates, tarifWeekday, tarifWeekend, kapasitas, layananTambahans = [], oldLayanan = {}) {
        const toYMD = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        const today = new Date();
        const minMonth = new Date(today.getFullYear(), today.getMonth(), 1);

        return {
            // STATE
            showConfirm: false,
            month: new Date(),
            minMonth: minMonth,
            booked: bookedDates || {},

            showCalendar: false,

            tgl_checkin: @json(old('tgl_checkin', '')),
            tgl_checkout: @json(old('tgl_checkout', '')),
            jumlah_malam: @json(old('jumlah_malam', '')) || 0,
            jumlah_tamu: Number(@json(old('jumlah_tamu', 1))) || 1,
            kapasitas: kapasitas,
            tarifWeekday: tarifWeekday,
            tarifWeekend: tarifWeekend,
            tamu_mode: @json(old('tamu_mode', 'terdaftar')),

            // layanan tambahan
            allServices: (layananTambahans || []).map((s) => ({
                id: Number(s.id),
                nama: s.nama_layanan,
                tarif: Number(s.tarif_layanan || 0),
            })),

            oldLayanan: oldLayanan || {},

            selectedServiceId: '',
            selectedServices: [],

            // computed biaya
            get extra_guest_count() {
                return Math.max(0, this.jumlah_tamu - this.kapasitas);
            },
            get extra_guest_fee() {
                return this.extra_guest_count * 10000;
            },
            get total_dasar() {
                if (!this.tgl_checkin || !this.tgl_checkout) return 0;

                const start = new Date(this.tgl_checkin);
                const end   = new Date(this.tgl_checkout);

                if (isNaN(start) || isNaN(end) || end <= start) return 0;

                let total = 0;
                const cur = new Date(start);

                while (cur < end) {
                    const dayOfWeek = cur.getDay(); // 0=Min,6=Sab
                    const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);
                    total += isWeekend ? this.tarifWeekend : this.tarifWeekday;
                    cur.setDate(cur.getDate() + 1);
                }

                return total;
            },
            get grand_total() {
                // total_bayar di tabel reservasi (kamar + kelebihan tamu)
                return this.total_dasar + this.extra_guest_fee;
            },
            get total_layanan() {
                return this.selectedServices.reduce((sum, s) => {
                    const qty = Number(s.qty || 0);
                    return sum + (s.tarif * qty);
                }, 0);
            },
            get total_semua() {
                // total pembayaran = reservasi + layanan
                return this.grand_total + this.total_layanan;
            },

            // LABEL BULAN
            get monthLabel() {
                return this.month.toLocaleString('id-ID', {
                    month: 'long',
                    year: 'numeric',
                });
            },

            // KALENDER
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

                const today    = new Date();
                const todayStr = toYMD(today);

                const checkinStr  = this.tgl_checkin || null;
                const checkoutStr = this.tgl_checkout || null;

                const weeks = [];
                let cur = new Date(start);
                let w   = [];

                while (cur <= end) {
                    const dateStr        = toYMD(cur);
                    const isCurrentMonth = (cur.getMonth() === this.month.getMonth());
                    const isBooked       = !!this.booked[dateStr];
                    const isToday        = (dateStr === todayStr);
                    const isPast         = dateStr < todayStr;

                    const isStart = !!checkinStr && dateStr === checkinStr;
                    const isEnd   = !!checkoutStr && dateStr === checkoutStr;
                    const inRange = !!(checkinStr && checkoutStr && dateStr > checkinStr && dateStr < checkoutStr);
                    const isSelectedRange = isStart || isEnd || inRange;

                    const classes = {
                        // transparansi bulan lain
                        'opacity-40': !isCurrentMonth,

                        // merah (booked)
                        'bg-rose-500 text-white border border-rose-500 font-semibold cursor-not-allowed':
                            isBooked,

                        // biru (tanggal terpilih / dalam range)
                        'bg-sky-500 text-white border border-sky-500 font-semibold':
                            !isBooked && isSelectedRange,

                        // hijau (hari ini) — hanya kalau bukan range & bukan booked
                        'bg-emerald-50 text-emerald-700 border border-emerald-300 font-semibold':
                            !isBooked && !isSelectedRange && isToday,

                        // abu (tanggal berlalu) — hanya kalau bukan range & bukan booked
                        'text-slate-400 border border-transparent cursor-not-allowed':
                            !isBooked && !isSelectedRange && !isToday && isPast,

                        // default (bisa diklik)
                        'text-slate-600 border border-transparent hover:bg-slate-100 dark:hover:bg-slate-800':
                            !isBooked && !isSelectedRange && !isToday && !isPast,
                    };

                    w.push({
                        day: cur.getDate(),
                        dateStr,
                        isCurrentMonth,
                        isBooked,
                        isToday,
                        isPast,
                        classes,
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

            // AKSI KALENDER
            nextMonth() {
                this.month = new Date(this.month.getFullYear(), this.month.getMonth() + 1, 1);
            },
            prevMonth() {
                const newMonth = new Date(this.month.getFullYear(), this.month.getMonth() - 1, 1);
                if (newMonth < this.minMonth) return; // tidak boleh mundur sebelum bulan sekarang
                this.month = newMonth;
            },
            goToday() {
                this.month = new Date();
            },

            // reset tanggal
            resetDates() {
                this.tgl_checkin  = '';
                this.tgl_checkout = '';
                this.jumlah_malam = 0;
            },

            // pilih hari
            selectDay(day) {
                if (day.isBooked || day.isPast) return;

                // 1) belum ada check-in, atau sudah complete range → mulai range baru
                if (!this.tgl_checkin || (this.tgl_checkin && this.tgl_checkout)) {
                    this.tgl_checkin  = day.dateStr;
                    this.tgl_checkout = '';
                    this.jumlah_malam = 0;
                    return;
                }

                // 2) sudah ada check-in, belum ada check-out
                if (this.tgl_checkin && !this.tgl_checkout) {
                    const checkinStr = this.tgl_checkin;

                    // klik di tanggal yang sama → reset (mulai ulang)
                    if (day.dateStr === checkinStr) {
                        this.resetDates();
                        return;
                    }

                    // pilih sebelum check-in → jadikan check-in baru
                    if (day.dateStr < checkinStr) {
                        this.tgl_checkin  = day.dateStr;
                        this.tgl_checkout = '';
                        this.jumlah_malam = 0;
                        return;
                    }

                    // cek apakah di range ada tanggal ter-booking
                    if (this.rangeHasBooked(this.tgl_checkin, day.dateStr)) {
                        alert('Rentang tanggal yang dipilih melewati tanggal yang sudah terisi.');
                        return;
                    }

                    this.tgl_checkout = day.dateStr;
                    this.updateNights();
                    // kalender tetap terbuka
                }
            },

            rangeHasBooked(fromStr, toStr) {
                let cur = new Date(fromStr);
                const end = new Date(toStr);

                while (cur < end) {
                    const d = toYMD(cur);
                    if (this.booked[d]) return true;
                    cur.setDate(cur.getDate() + 1);
                }
                return false;
            },

            updateNights() {
                if (!this.tgl_checkin || !this.tgl_checkout) {
                    this.jumlah_malam = 0;
                    return;
                }

                const start = new Date(this.tgl_checkin);
                const end   = new Date(this.tgl_checkout);

                if (isNaN(start) || isNaN(end) || end <= start) {
                    this.jumlah_malam = 0;
                    return;
                }

                const diffMs  = end - start;
                const diffDay = diffMs / (1000 * 60 * 60 * 24);
                this.jumlah_malam = diffDay;
            },

            // --- layanan tambahan actions ---
            addSelectedService() {
                const id = Number(this.selectedServiceId || 0);
                if (!id) return;

                // kalau sudah ada di list, naikkan qty saja
                const existing = this.selectedServices.find(s => s.id === id);
                if (existing) {
                    existing.qty = Number(existing.qty || 0) + 1;
                    this.selectedServiceId = '';
                    return;
                }

                const src = this.allServices.find(s => s.id === id);
                if (!src) return;

                this.selectedServices.push({
                    id: src.id,
                    nama: src.nama,
                    tarif: src.tarif,
                    qty: 1,
                });

                this.selectedServiceId = '';
            },
            removeService(index) {
                this.selectedServices.splice(index, 1);
            },
            incQty(index) {
                const svc = this.selectedServices[index];
                if (!svc) return;
                svc.qty = Number(svc.qty || 0) + 1;
            },
            decQty(index) {
                const svc = this.selectedServices[index];
                if (!svc) return;
                const current = Number(svc.qty || 0);
                if (current <= 1) {
                    this.removeService(index);
                } else {
                    svc.qty = current - 1;
                }
            },

            formatRupiah(value) {
                const v = Number(value || 0);
                return 'Rp' + v.toLocaleString('id-ID', { maximumFractionDigits: 0 });
            },

            // init awal
            init() {
                // kalau ada old('tgl_checkin'), buka bulan itu
                if (this.tgl_checkin) {
                    const d = new Date(this.tgl_checkin);
                    if (!isNaN(d)) {
                        this.month = new Date(d.getFullYear(), d.getMonth(), 1);
                    }
                }

                if (this.oldLayanan && typeof this.oldLayanan === 'object') {
                    Object.entries(this.oldLayanan).forEach(([id, row]) => {
                        const svcSrc = this.allServices.find(s => s.id === Number(id));
                        if (!svcSrc) return;

                        const qty = Number((row && row.jumlah) || 0);
                        if (qty <= 0) return;

                        // hindari duplikat
                        if (this.selectedServices.find(s => s.id === svcSrc.id)) return;

                        this.selectedServices.push({
                            id: svcSrc.id,
                            nama: svcSrc.nama,
                            tarif: svcSrc.tarif,
                            qty: qty,
                        });
                    });
                }

            },
            openConfirm() {
                // Validasi ringan sebelum konfirmasi
                if (!this.tgl_checkin || !this.tgl_checkout) {
                    alert('Silakan pilih tanggal check-in dan check-out terlebih dahulu.');
                    return;
                }

                if (this.jumlah_malam <= 0) {
                    alert('Jumlah malam tidak valid.');
                    return;
                }

                this.showConfirm = true;
            },

            submitForm() {
                this.showConfirm = false;
                this.$nextTick(() => {
                    this.$root.querySelector('form').submit();
                });
            },

        }
    }
</script>


