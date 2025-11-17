<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Kelola Ketersediaan Properti
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success>{{ session('success') }}</x-alert.success>
            @endif

            {{-- NAV kecil: tabs status + search --}}
            @php
                $tabs = [
                    ['key'=>null,               'label'=>'Semua',           'count'=>$counts['all'] ?? 0],
                    ['key'=>'tersedia',         'label'=>'Tersedia',        'count'=>$counts['tersedia'] ?? 0],
                    ['key'=>'tidak_tersedia',   'label'=>'Tidak Tersedia',  'count'=>$counts['tidak_tersedia'] ?? 0],
                ];
            @endphp

            <div class="top-[64px] z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur border border-slate-100/70 dark:border-slate-800/70 rounded-2xl">
                <div class="bg-gradient-to-r from-[#118EEE] to-[#0D64B8] px-4 sm:px-6 lg:px-8 py-3 rounded-t-2xl">
                    <div class="flex items-center justify-between gap-3 text-white">
                        <div class="font-semibold">Ketersediaan Properti</div>
                    </div>
                </div>

                <div class="px-4 sm:px-6 lg:px-8 py-3">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($tabs as $t)
                                @php $active = ($status === $t['key']) || (is_null($status) && is_null($t['key'])); @endphp
                                <a href="{{ route('availability.propertis.index', array_filter(['status'=>$t['key'],'q'=>$q], fn($v)=>filled($v))) }}"
                                   class="inline-flex h-9 items-center gap-2 rounded-xl px-3 text-sm font-medium
                                          border transition
                                          {{ $active
                                            ? 'bg-[#118EEE] text-white border-[#118EEE]'
                                            : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                                    <span>{{ $t['label'] }}</span>
                                    <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full px-1 text-[11px]
                                                 {{ $active ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-100' }}">
                                        {{ $t['count'] }}
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        <form method="GET" class="flex items-center gap-2">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <x-text-input
                                name="q" value="{{ $q }}" placeholder="Cari kode / nama / tipe…"
                                class="w-64 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800
                                       text-slate-800 dark:text-slate-100 placeholder:text-slate-400
                                       focus:border-[#118EEE] focus:ring-[#118EEE]" />
                            <button
                                class="inline-flex h-9 items-center rounded-xl bg-[#118EEE] px-4 text-sm font-semibold text-white
                                       shadow-[0_8px_20px_rgba(17,142,238,0.18)] hover:bg-[#0D64B8]
                                       focus:outline-none focus:ring-2 focus:ring-[#118EEE] focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                                Cari
                            </button>
                            @if($q || $status)
                                <a href="{{ route('availability.propertis.index') }}"
                                   class="inline-flex h-9 items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700
                                          bg-white dark:bg-slate-800 px-3 text-sm font-medium
                                          text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl border border-slate-100 dark:border-slate-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-white">
                            <tr class="bg-gradient-to-r from-[#118EEE] to-[#0D64B8]">
                                <th class="px-4 py-3 text-left font-semibold">Properti</th>
                                <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                                <th class="px-4 py-3 text-center font-semibold">Status</th>
                                <th class="px-4 py-3 text-center font-semibold">Unit</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($items as $p)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3">
                                    <div class="font-medium">{{ $p->nama_properti }}</div>
                                    <div class="text-xs text-slate-500">#{{ $p->kode_properti }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $p->tipe_properti }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $p->status_badge_classes }}">
                                        {{ str($p->status)->headline() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        {{-- dec --}}
                                        <form method="POST" action="{{ route('availability.propertis.units', $p) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="dec">
                                            <button
                                                class="inline-flex items-center justify-center h-8 w-8 rounded-lg border
                                                       border-slate-200 dark:border-slate-700
                                                       bg-white dark:bg-slate-800
                                                       text-slate-700 dark:text-slate-200
                                                       hover:bg-slate-50 dark:hover:bg-slate-700"
                                                title="Kurangi 1">
                                                −
                                            </button>
                                        </form>

                                        <span class="inline-flex min-w-[40px] items-center justify-center h-8 rounded-lg
                                                     bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 font-semibold">
                                            {{ $p->jumlah_unit }}
                                        </span>

                                        {{-- inc --}}
                                        <form method="POST" action="{{ route('availability.propertis.units', $p) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="inc">
                                            <button
                                                class="inline-flex items-center justify-center h-8 w-8 rounded-lg border
                                                       border-slate-200 dark:border-slate-700
                                                       bg-white dark:bg-slate-800
                                                       text-slate-700 dark:text-slate-200
                                                       hover:bg-slate-50 dark:hover:bg-slate-700"
                                                title="Tambah 1">
                                                +
                                            </button>
                                        </form>

                                        
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('availability.propertis.toggle', $p) }}">
                                            @csrf @method('PATCH')
                                            <button
                                                class="inline-flex items-center h-8 rounded-lg px-3 text-xs font-semibold text-white
                                                       bg-gradient-to-r from-[#118EEE] to-[#0D64B8] hover:opacity-95">
                                                {{ $p->status === 'tersedia' ? 'Tandai Tidak Tersedia' : 'Tandai Tersedia' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada data.</td>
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
