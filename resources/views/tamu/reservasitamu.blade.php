<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                    Katalog Properti
                </h2>
                <p class="text-sm text-slate-500">
                    Lihat semua villa & glamping, lalu pilih properti untuk membuat reservasi.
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

    <div class="py-6">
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
                        @endphp

                        <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
                            @if(!empty($p->gambar_properti))
                                <img src="{{ asset('storage/'.$p->gambar_properti) }}"
                                     alt="{{ $p->nama_properti }}"
                                     class="h-32 w-full object-cover">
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

                                <div class="mt-3 flex items-center justify-end gap-2">
                                    <a href="{{ route('reservasi.tamu.create', $p->id) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#118EEE] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#0D64B8]">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Pesan Properti Ini
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
