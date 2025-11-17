<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">Detail Properti</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        @if($properti->gambar_properti)
                            <img src="{{ asset('storage/'.$properti->gambar_properti) }}" class="w-full rounded-xl border" alt="Gambar">
                        @else
                            <div class="aspect-[4/3] w-full rounded-xl border grid place-items-center text-slate-400">Tidak ada gambar</div>
                        @endif
                    </div>
                    <div class="md:col-span-2 space-y-3 text-sm">
                        <div><span class="font-semibold">Kode:</span> {{ $properti->kode_properti }}</div>
                        <div><span class="font-semibold">Nama:</span> {{ $properti->nama_properti }}</div>
                        <div><span class="font-semibold">Tipe:</span> {{ $properti->tipe_properti }}</div>
                        <div><span class="font-semibold">Tarif Weekend:</span> Rp{{ number_format($properti->tarif_weekend,2,',','.') }}</div>
                        <div><span class="font-semibold">Tarif Weekday:</span> Rp{{ number_format($properti->tarif_weekday,2,',','.') }}</div>
                        <div><span class="font-semibold">Unit:</span> {{ $properti->jumlah_unit }}</div>
                        <div><span class="font-semibold">Status:</span> {{ ucfirst($properti->status) }}</div>
                        <div><span class="font-semibold">Deskripsi:</span> {{ $properti->deskripsi_properti ?: '-' }}</div>

                        <div class="pt-4">
                            <a href="{{ route('propertis.edit', $properti) }}" class="px-4 py-2 rounded-xl bg-[#118EEE] text-white">Edit</a>
                            <a href="{{ route('propertis.index') }}" class="ms-2 px-4 py-2 rounded-xl border">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</x-app-layout>
