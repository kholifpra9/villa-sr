<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Reservasi') }}
        </h2>
    </x-slot>

    @include('admin.reservasis.partials.nav')

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success>{{ session('success') }}</x-alert.success>
            @endif

            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl border border-slate-100 dark:border-slate-800">
                <div class="px-4 py-3 bg-gradient-to-r from-[#118EEE] to-[#0D64B8] text-white">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold tracking-wide uppercase">Daftar Reservasi</h3>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="sticky top-0 z-10">
                            <tr class="bg-[#EAF5FF] dark:bg-slate-800/80 text-[#0D64B8] dark:text-slate-200 uppercase text-[11px] tracking-wider">
                                <th class="px-4 py-3 text-left font-semibold">ID</th>
                                <th class="px-4 py-3 text-left font-semibold">Tamu</th>
                                <th class="px-4 py-3 text-left font-semibold">Properti</th>
                                <th class="px-4 py-3 text-left font-semibold">Check-in / out</th>
                                <th class="px-4 py-3 text-right font-semibold">Tamu / Malam</th>
                                <th class="px-4 py-3 text-right font-semibold">Total</th>
                                <th class="px-4 py-3 text-center font-semibold">Status</th>
                                <th class="px-4 py-3 text-center font-semibold">Pembayaran</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($items as $it)
                            @php
                                $statusMap = [
                                'pending'     => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','icon'=>"<path d='M12 8v4m0 4h.01'/>"],
                                'confirmed'   => ['bg'=>'bg-blue-50','fg'=>'text-blue-700','ring'=>'ring-blue-200','icon'=>"<path d='M20 6L9 17l-5-5'/>"],
                                'checkin'     => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','icon'=>"<path d='M9 12h9m0 0-3-3m3 3-3 3'/>"],
                                'selesai'     => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','icon'=>"<path d='M5 13l4 4L19 7'/>"],
                                'dibatalkan'  => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','icon'=>"<path d='M6 6l12 12M6 18L18 6'/>"],
                                ];
                                $s = $statusMap[$it->status] ?? ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','icon'=>"<circle cx='12' cy='12' r='2'/>"];
                            @endphp

                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40">
                                {{-- ID --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="font-medium text-slate-900 dark:text-slate-100">#{{ $it->id }}</div>
                                </td>

                                {{-- Tamu --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="font-medium text-slate-900 dark:text-slate-100">
                                        {{ $it->nama_tamu_display }}
                                    </div>

                                    @if($it->nama_tamu)
                                        <div class="text-[11px] text-slate-500">
                                            Dibuat oleh: {{ $it->user->name }}
                                        </div>
                                    @else
                                        <div class="text-xs text-slate-500">
                                            {{ $it->user->email }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Properti --}}
                                <td class="px-4 py-3 align-top">
                                    <div class="font-medium text-slate-900 dark:text-slate-100">{{ $it->properti->nama_properti }}</div>
                                    <div class="text-xs text-slate-500">#{{ $it->properti->kode_properti }}</div>
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-4 py-3 align-top text-slate-700 dark:text-slate-200">
                                    {{ $it->tgl_checkin->format('d M Y') }}
                                    <span class="text-slate-400">→</span>
                                    {{ $it->tgl_checkout->format('d M Y') }}
                                </td>

                                {{-- Tamu / Malam --}}
                                <td class="px-4 py-3 text-right align-top text-slate-700 dark:text-slate-200">
                                    {{ $it->jumlah_tamu }} <span class="text-slate-400">/</span> {{ $it->jumlah_malam }}
                                </td>

                                {{-- Total --}}
                                <td class="px-4 py-3 text-right align-top font-semibold text-slate-900 dark:text-slate-100">
                                    Rp{{ number_format($it->total_tagihan,2,',','.') }}
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-3 text-center align-top">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $s['bg'] }} {{ $s['fg'] }} {{ $s['ring'] }} dark:ring-1 dark:{{ $s['ring'] }}">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $s['icon'] !!}</svg>
                                        {{ ucfirst($it->status) }}
                                    </span>
                                </td>

                                @php
                                    $payMap = [
                                        'belum_bayar'   => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','text'=>'Belum Bayar'],
                                        'menunggu'      => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','text'=>'Menunggu','icon'=>"<path d='M12 8v4m0 4h.01'/>"],
                                        'terverifikasi' => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','text'=>'Terverifikasi','icon'=>"<path d='M20 6L9 17l-5-5'/>"],
                                        'ditolak'       => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','text'=>'Ditolak','icon'=>"<path d='M6 6l12 12M6 18L18 6'/>"],
                                    ];
                                    $pb = $payMap[$it->status_bayar] ?? $payMap['belum_bayar'];
                                @endphp

                                <td class="px-4 py-3 text-center align-top">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $pb['bg'] }} {{ $pb['fg'] }} {{ $pb['ring'] }}">
                                        {{ $pb['text'] }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right align-top">
                                    <div class="inline-flex flex-wrap gap-1.5 justify-end">
                                        @if($it->canConfirm())
                                        <form method="POST" action="{{ route('reservasis.confirm', $it) }}" onsubmit="return confirm('Konfirmasi reservasi ini?')">
                                            @csrf @method('PATCH')
                                            <button class="inline-flex items-center gap-1.5 h-8 rounded-lg bg-blue-600 px-3 text-xs font-semibold text-white hover:bg-blue-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                                            Confirm
                                            </button>
                                        </form>
                                        @endif

                                        @if($it->canCancel())
                                        <form method="POST" action="{{ route('reservasis.cancel', $it) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                                            @csrf @method('PATCH')
                                            <button class="inline-flex items-center gap-1.5 h-8 rounded-lg bg-rose-600 px-3 text-xs font-semibold text-white hover:bg-rose-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M6 18L18 6"/></svg>
                                            Batalkan
                                            </button>
                                        </form>
                                        @endif

                                        @if($it->canCheckin())
                                            <form method="POST" action="{{ route('reservasis.checkin', $it) }}" onsubmit="return confirm('Proses check-in?')">
                                                @csrf @method('PATCH')
                                                <button
                                                    class="inline-flex items-center gap-1.5 h-8 rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white
                                                        hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M9 12h9m0 0-3-3m3 3-3 3" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M4 5h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4z"/>
                                                    </svg>
                                                    Check-in
                                                </button>
                                            </form>
                                        @endif

                                        @if($it->canSelesai())
                                            <form method="POST" action="{{ route('reservasis.selesai', $it) }}" onsubmit="return confirm('Selesaikan / check-out?')">
                                                @csrf @method('PATCH')
                                                <button
                                                     class="inline-flex items-center gap-1.5 h-8 rounded-lg bg-red-600 px-3 text-xs font-semibold text-white
                                                        hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M15 12H6m0 0 3 3m-3-3 3-3" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M20 5h-8a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h8z"/>
                                                    </svg>
                                                    Selesai 
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('reservasis.show', $it) }}"
                                        class="inline-flex items-center gap-1.5 h-8 rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold
                                                text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700
                                                focus:outline-none focus:ring-2 focus:ring-slate-300 dark:focus:ring-slate-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada data.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3">
                    {{ $items->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
