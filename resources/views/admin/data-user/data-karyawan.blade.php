<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                {{ __('Data Karyawan') }}
            </h2>

            <div class="flex w-full sm:w-auto items-center gap-2">
                <form method="GET" class="flex items-stretch gap-2 w-full sm:w-80">
                    <div class="relative flex-1">
                        <x-text-input
                            name="q"
                            value="{{ $q }}"
                            class="w-full pl-9 pr-8"
                            placeholder="Cari nama/email/telepon…"
                        />
                        {{-- ikon search --}}
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-2 flex items-center text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M13.293 14.707a8 8 0 1 1 1.414-1.414l3 3a1 1 0 0 1-1.414 1.414l-3-3ZM14 8a6 6 0 1 0-12 0 6 6 0 0 0 12 0Z" clip-rule="evenodd"/>
                            </svg>
                        </span>

                        {{-- tombol clear saat ada query --}}
                        @if(!empty($q))
                        <a href="{{ route('data-karyawan.index') }}"
                           class="absolute inset-y-0 right-0 pr-2 flex items-center text-slate-400 hover:text-slate-600"
                           title="Bersihkan pencarian"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="inline-flex items-center rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success class="mb-2">{{ session('success') }}</x-alert.success>
            @endif

            {{-- CARD TABLE --}}
            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl border border-slate-100 dark:border-slate-800">
                <div class="px-4 py-3 bg-gradient-to-r from-[#118EEE] to-[#0D64B8] text-white">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold tracking-wide uppercase">Daftar karyawan</h3>
                        {{-- info ringkas hasil pencarian --}}
                        @isset($karyawans)
                            <span class="text-xs/5 bg-white/10 px-2 py-1 rounded-md">
                                {{ $karyawans->total() }} data
                                @if(!empty($q)) untuk "{{ $q }}" @endif
                            </span>
                        @endisset
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="sticky top-0 z-10">
                            <tr class="bg-[#EAF5FF] dark:bg-slate-800/80 text-[#0D64B8] dark:text-slate-200 uppercase text-[11px] tracking-wider">
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-left">No. Telepon</th>
                                <th class="px-4 py-3 text-left">Alamat</th>
                                <th class="px-4 py-3 text-left">Tanggal Lahir</th>
                                <th class="px-4 py-3 text-left">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($karyawans as $karyawan)
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40">
                                    <td class="px-4 py-3 font-medium">{{ $karyawan->name }}</td>
                                    <td class="px-4 py-3">{{ $karyawan->email }}</td>
                                    <td class="px-4 py-3">{{ $karyawan->no_telp ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($karyawan->alamat, 30) ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        {{ $karyawan->tanggal_lahir ? \Carbon\Carbon::parse($karyawan->tanggal_lahir)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $karyawan->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-center text-slate-500" colspan="7">
                                        @if(!empty($q))
                                            Tidak ada data karyawan yang sesuai dengan pencarian "{{ $q }}".
                                        @else
                                            Belum ada data karyawan.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3">
                    {{ $karyawans->links() }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>