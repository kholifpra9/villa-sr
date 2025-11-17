<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
                    Riwayat Reservasi
                </h2>
                <p class="text-sm text-slate-500">
                    Reservasi yang pernah kamu buat di Sindang Restu.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success>{{ session('success') }}</x-alert.success>
            @endif

            @if($items->isEmpty())
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-8 text-center text-slate-500">
                    Kamu belum punya riwayat reservasi.
                    <div class="mt-3">
                        <a href="{{ route('katalog.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-[#118EEE] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0D64B8]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Buat Reservasi
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                    <div class="px-4 py-3 bg-gradient-to-r from-[#118EEE] to-[#0D64B8] text-white rounded-t-2xl">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h3 class="text-sm font-semibold tracking-wide uppercase">
                                Riwayat Reservasi Kamu
                            </h3>

                            {{-- FILTER --}}
                            <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
                                <select
                                    name="status"
                                    class="rounded-xl border border-slate-200 bg-white/90 text-slate-700 px-2 py-1 focus:border-[#118EEE] focus:ring-[#118EEE]">
                                    <option value="">Semua status reservasi</option>
                                    @foreach(['pending','confirmed','checkin','selesai','dibatalkan'] as $opt)
                                        <option value="{{ $opt }}" @selected(request('status') === $opt)>
                                            {{ ucfirst($opt) }}
                                        </option>
                                    @endforeach
                                </select>

                                <select
                                    name="bayar"
                                    class="rounded-xl border border-slate-200 bg-white/90 text-slate-700 px-2 py-1 focus:border-[#118EEE] focus:ring-[#118EEE]">
                                    <option value="">Semua pembayaran</option>
                                    <option value="belum_lunas" @selected(request('bayar') === 'belum_lunas')>
                                        Belum Lunas
                                    </option>
                                    <option value="lunas" @selected(request('bayar') === 'lunas')>
                                        Lunas
                                    </option>
                                </select>

                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-white/40 bg-white/10 px-3 py-1 text-[11px] font-semibold hover:bg-white/20">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16v2l-6 7v5l-4-2v-3L4 6z" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Terapkan
                                </button>

                                @if(request('status') || request('bayar'))
                                    <a href="{{ route('tamu.riwayat.index') }}"
                                       class="inline-flex items-center gap-1.5 rounded-xl border border-white/40 bg-white/0 px-3 py-1 text-[11px] font-semibold hover:bg-white/10">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($items as $it)
                                @php
                                    // Status reservasi
                                    $statusMap = [
                                        'pending'     => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','text'=>'Pending','icon'=>"<path d='M12 8v4m0 4h.01'/>"],
                                        'confirmed'   => ['bg'=>'bg-blue-50','fg'=>'text-blue-700','ring'=>'ring-blue-200','text'=>'Confirmed','icon'=>"<path d='M20 6L9 17l-5-5'/>"],
                                        'checkin'     => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','text'=>'Check-in','icon'=>"<path d='M9 12h9m0 0-3-3m3 3-3 3'/>"],
                                        'selesai'     => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','text'=>'Selesai','icon'=>"<path d='M5 13l4 4L19 7'/>"],
                                        'dibatalkan'  => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','text'=>'Dibatalkan','icon'=>"<path d='M6 6l12 12M6 18L18 6'/>"],
                                    ];
                                    $s = $statusMap[$it->status] ?? $statusMap['pending'];

                                    // Status pembayaran (pakai status_bayar untuk badge kecil)
                                    $payMap = [
                                        'belum_bayar'   => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','text'=>'Belum Bayar'],
                                        'menunggu'      => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','text'=>'Menunggu Verifikasi'],
                                        'terverifikasi' => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','text'=>'Terverifikasi'],
                                        'ditolak'       => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','text'=>'Ditolak'],
                                    ];
                                    $pb = $payMap[$it->status_bayar] ?? $payMap['belum_bayar'];

                                    $totalTagihan = $it->pembayaran->total_bayar ?? $it->total_tagihan;
                                @endphp

                                <a href="{{ route('tamu.riwayat.show', $it) }}"
                                   class="group flex flex-col h-full rounded-2xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:border-[#118EEE]/60 hover:shadow-md transition">
                                    {{-- Header card --}}
                                    <div class="px-4 pt-3 flex items-start justify-between gap-2">
                                        <div class="space-y-0.5">
                                            <div class="text-[11px] text-slate-400">
                                                Reservasi #{{ $it->id }}
                                            </div>
                                            <div class="font-semibold text-slate-800 dark:text-slate-100">
                                                {{ $it->properti->nama_properti }}
                                            </div>
                                            <div class="text-[11px] text-slate-500">
                                                #{{ $it->properti->kode_properti }}
                                            </div>
                                        </div>

                                        <div class="flex flex-col items-end gap-1">
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $s['bg'] }} {{ $s['fg'] }} {{ $s['ring'] }}">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    {!! $s['icon'] !!}
                                                </svg>
                                                {{ $s['text'] }}
                                            </span>

                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 {{ $pb['bg'] }} {{ $pb['fg'] }} {{ $pb['ring'] }}">
                                                {{ $pb['text'] }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Body card --}}
                                    <div class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300 space-y-2 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <div class="text-[11px] text-slate-500">Check-in / Check-out</div>
                                                <div class="font-medium text-slate-800 dark:text-slate-100 text-xs">
                                                    {{ $it->tgl_checkin->format('d M Y') }}
                                                    <span class="text-slate-400">→</span>
                                                    {{ $it->tgl_checkout->format('d M Y') }}
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-[11px] text-slate-500">Tamu / Malam</div>
                                                <div class="font-medium text-slate-800 dark:text-slate-100 text-xs">
                                                    {{ $it->jumlah_tamu }}
                                                    <span class="text-slate-400">/</span>
                                                    {{ $it->jumlah_malam }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="border-t border-dashed border-slate-200 dark:border-slate-700 pt-2 mt-1 flex items-center justify-between">
                                            <div class="text-[11px] text-slate-500">
                                                Total Tagihan
                                            </div>
                                            <div class="text-sm font-semibold text-slate-900 dark:text-slate-50">
                                                Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between text-[11px] text-slate-500 mt-1">
                                            <span>
                                                Dibuat: {{ $it->created_at->format('d M Y H:i') }}
                                            </span>
                                            <span class="inline-flex items-center gap-1 text-[#118EEE] group-hover:underline">
                                                Lihat detail
                                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $items->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
