<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">Detail Layanan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl p-6 border border-slate-100 dark:border-slate-800 space-y-3 text-sm">
                <div><span class="font-semibold">Nama:</span> {{ $item->nama_layanan }}</div>
                <div><span class="font-semibold">Tarif:</span> Rp{{ number_format($item->tarif_layanan,2,',','.') }}</div>
                <div><span class="font-semibold">Deskripsi:</span> {{ $item->deskripsi ?: '-' }}</div>

                <div class="pt-4">
                    <a href="{{ route('layanan-tambahans.edit', $item) }}" class="px-4 py-2 rounded-xl bg-[#118EEE] text-white">Edit</a>
                    <a href="{{ route('layanan-tambahans.index') }}" class="ms-2 px-4 py-2 rounded-xl border">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
