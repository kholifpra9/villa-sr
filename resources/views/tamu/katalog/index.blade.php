@php
    use Carbon\Carbon;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                    Pemesanan Properti
                </h2>
                <p class="text-sm text-slate-500">
                    Pilih properti, cek jadwal di kalender, lalu buat reservasi.
                </p>
            </div>

            <form method="GET" class="w-full sm:w-72">
                <x-text-input
                    name="q"
                    value="{{ $q }}"
                    class="w-full"
                    placeholder="Cari nama / kode properti..."
                />
            </form>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ openId: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success>{{ session('success') }}</x-alert.success>
            @endif

            @if($propertis->isEmpty())
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-6 text-center text-slate-500">
                    Tidak ada properti ditemukan.
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($propertis as $p)
                        @php
                            $statusColor = match ($p->status ?? 'tersedia') {
                                'tersedia'       => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'tidak_tersedia' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default          => 'bg-slate-50 text-slate-700 ring-slate-200',
                            };

                            $isUnavailable = ($p->status === 'tidak_tersedia');

                            // Reservasi aktif untuk properti ini (sudah di-eager load dari controller)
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

                        <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
                            @if(!empty($p->gambar_properti))
                                <img src="{{ asset('storage/'.$p->gambar_properti) }}"
                                    alt="{{ $p->nama_properti }}"
                                    class="h-32 w-full object-cover">
                            @else
                                <div class="h-32 w-full bg-slate-100 flex items-center justify-center text-slate-400 text-xs">
                                    Tidak ada gambar
                                </div>
                            @endif

                            <div class="p-4 flex flex-col gap-3 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="text-xs text-slate-400">#{{ $p->kode_properti }}</div>
                                        <h3 class="font-semibold text-slate-800 dark:text-slate-100">
                                            {{ $p->nama_properti }}
                                        </h3>
                                        <div class="text-xs text-slate-500">
                                            Tipe: {{ $p->tipe_properti }}
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-[11px] font-semibold ring-1 {{ $statusColor }}">
                                        {{ ucfirst(str_replace('_',' ',$p->status ?? 'tersedia')) }}
                                    </span>
                                </div>

                                @if(!empty($p->deskripsi_properti))
                                    <p class="text-xs text-slate-500 line-clamp-3">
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

                                        {{-- buat reservasi, bawa properti_id (tamu sudah login) --}}
                                        <a href="{{ route('tamu.reservasi.create', ['properti_id' => $p->id]) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#118EEE] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#0D64B8]">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Buat Reservasi
                                        </a>
                                    @else
                                        <p class="text-[11px] font-semibold text-rose-600">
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
                            {{-- END MODAL --}}
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

{{-- Komponen kalender untuk Alpine --}}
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
