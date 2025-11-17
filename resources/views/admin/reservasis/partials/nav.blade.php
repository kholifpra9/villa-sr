@php
    $tabs = [
        ['key'=>null,        'label'=>'Semua',    'count'=>($counts['pending']??0)+($counts['confirmed']??0)+($counts['checkin']??0)+($counts['selesai']??0)],
        ['key'=>'pending',   'label'=>'Pending',  'count'=>$counts['pending']   ?? 0],
        ['key'=>'confirmed', 'label'=>'Confirmed','count'=>$counts['confirmed'] ?? 0],
        ['key'=>'checkin',   'label'=>'Check-in', 'count'=>$counts['checkin']   ?? 0],
        ['key'=>'selesai',   'label'=>'Selesai',  'count'=>$counts['selesai']   ?? 0],
        ['key'=>'dibatalkan',   'label'=>'Dibatalkan',  'count'=>$counts['dibatalkan']   ?? 0],
    ];
@endphp

<div class="top-[64px] z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur border-b border-slate-100/60 dark:border-slate-800/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- ROW 1: Tabs status --}}
        <div class="py-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach($tabs as $t)
                    @php $active = ($status === $t['key']) || (is_null($status) && is_null($t['key'])); @endphp
                    <a
                        href="{{ route('reservasis.index', array_filter(['status'=>$t['key'],'from'=>$from,'to'=>$to,'q'=>$q], fn($v)=>filled($v))) }}"
                        class="inline-flex h-9 items-center gap-2 rounded-xl px-3 text-sm font-medium transition
                               border focus:outline-none focus:ring-2 focus:ring-offset-2
                               {{ $active
                                  ? 'bg-[#118EEE] text-white border-[#118EEE] focus:ring-[#118EEE] dark:focus:ring-offset-slate-900'
                                  : 'bg-white/70 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 focus:ring-slate-300 dark:focus:ring-slate-700' }}"
                    >
                        <span class="leading-none">{{ $t['label'] }}</span>
                        <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full px-1 text-[11px] leading-none
                                     {{ $active ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-100' }}">
                            {{ $t['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="border-t border-slate-100/60 dark:border-slate-800/60"></div>

        <div class="py-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">

                <x-text-input
                    type="date" name="from" value="{{ $from }}"
                    class="w-40 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800
                           text-slate-800 dark:text-slate-100 placeholder:text-slate-400
                           focus:border-[#118EEE] focus:ring-[#118EEE]" />

                <span class="text-slate-400">—</span>

                <x-text-input
                    type="date" name="to" value="{{ $to }}"
                    class="w-40 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800
                           text-slate-800 dark:text-slate-100 placeholder:text-slate-400
                           focus:border-[#118EEE] focus:ring-[#118EEE]" />

                <x-text-input
                    name="q" value="{{ $q }}" placeholder="Cari tamu / properti…"
                    class="w-56 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800
                           text-slate-800 dark:text-slate-100 placeholder:text-slate-400
                           focus:border-[#118EEE] focus:ring-[#118EEE]" />

                <button
                    class="inline-flex h-9 items-center rounded-xl bg-[#118EEE] px-4 text-sm font-semibold text-white
                           shadow-[0_8px_20px_rgba(17,142,238,0.18)] hover:bg-[#0D64B8]
                           focus:outline-none focus:ring-2 focus:ring-[#118EEE] focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                    Filter
                </button>

                @if($from || $to || $q || $status)
                    <a
                        href="{{ route('reservasis.index') }}"
                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700
                               bg-white/70 dark:bg-slate-800/60 px-3 text-sm font-medium
                               text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800
                               focus:outline-none focus:ring-2 focus:ring-slate-300 dark:focus:ring-slate-700"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>
</div>
