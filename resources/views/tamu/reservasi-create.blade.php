<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                Reservasi {{ $properti->nama_properti }} ({{ $properti->kode_properti }})
            </h2>
            <p class="text-sm text-slate-500">
                Isi detail tanggal menginap dan jumlah tamu.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm p-6">
                <form method="POST" action="{{ route('reservasi.tamu.store') }}" class="space-y-4">
                    @csrf

                    <input type="hidden" name="properti_id" value="{{ $properti->id }}">

                    <div>
                        <x-input-label for="tgl_checkin" value="Tanggal Check-in" />
                        <x-text-input id="tgl_checkin" type="date" name="tgl_checkin"
                                      class="mt-1 block w-full"
                                      :value="old('tgl_checkin')" required />
                        <x-input-error :messages="$errors->get('tgl_checkin')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="tgl_checkout" value="Tanggal Check-out" />
                        <x-text-input id="tgl_checkout" type="date" name="tgl_checkout"
                                      class="mt-1 block w-full"
                                      :value="old('tgl_checkout')" required />
                        <x-input-error :messages="$errors->get('tgl_checkout')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="jumlah_tamu" value="Jumlah Tamu" />
                        <x-text-input id="jumlah_tamu" type="number" name="jumlah_tamu"
                                      class="mt-1 block w-full"
                                      min="1"
                                      :value="old('jumlah_tamu', 1)" required />
                        <p class="text-xs text-slate-500 mt-1">
                            Kapasitas maksimal: {{ $properti->kapasitas }} tamu.
                        </p>
                        <x-input-error :messages="$errors->get('jumlah_tamu')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="catatan" value="Catatan (opsional)" />
                        <textarea id="catatan" name="catatan" rows="3"
                                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:bg-slate-900 dark:border-slate-700">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ url()->previous() }}"
                           class="text-sm text-slate-500 hover:text-slate-700">
                            Batal
                        </a>
                        <x-primary-button>
                            Buat Reservasi
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
