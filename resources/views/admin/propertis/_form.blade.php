@props(['properti' => null, 'statusOptions' => [], 'tipeOptions' => []])

<div class="grid sm:grid-cols-2 gap-5">
    <div>
        <x-input-label value="Kode Properti" />
        <x-text-input name="kode_properti" value="{{ old('kode_properti', $properti->kode_properti ?? '') }}" class="w-full" required maxlength="10"/>
        <x-input-error :messages="$errors->get('kode_properti')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Nama Properti" />
        <x-text-input name="nama_properti" value="{{ old('nama_properti', $properti->nama_properti ?? '') }}" class="w-full" required maxlength="60"/>
        <x-input-error :messages="$errors->get('nama_properti')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label value="Deskripsi" />
        <x-textarea name="deskripsi_properti" rows="3" class="w-full">
            {{ old('deskripsi_properti', $properti->deskripsi_properti ?? '') }}
        </x-textarea>
        <x-input-error :messages="$errors->get('deskripsi_properti')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Tipe Properti" />
        <select name="tipe_properti" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-[#118EEE] focus:ring-[#118EEE]" required>
            @foreach($tipeOptions as $opt)
                <option value="{{ $opt }}" @selected(old('tipe_properti', $properti->tipe_properti ?? '') === $opt)>{{ $opt }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('tipe_properti')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Status" />
        <select name="status" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-[#118EEE] focus:ring-[#118EEE]" required>
            @foreach($statusOptions as $opt)
                <option value="{{ $opt }}" @selected(old('status', $properti->status ?? '') === $opt)>{{ ucfirst(str_replace('_',' ',$opt)) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Tarif Weekend (Rp)" />
        <x-text-input type="number" step="0.01" min="0" name="tarif_weekend" value="{{ old('tarif_weekend', $properti->tarif_weekend ?? 0) }}" class="w-full" required/>
        <x-input-error :messages="$errors->get('tarif_weekend')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Tarif Weekday (Rp)" />
        <x-text-input type="number" step="0.01" min="0" name="tarif_weekday" value="{{ old('tarif_weekday', $properti->tarif_weekday ?? 0) }}" class="w-full" required/>
        <x-input-error :messages="$errors->get('tarif_weekday')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Jumlah Unit" />
        <x-text-input type="number" min="0" name="jumlah_unit" value="{{ old('jumlah_unit', $properti->jumlah_unit ?? 0) }}" class="w-full" required/>
        <x-input-error :messages="$errors->get('jumlah_unit')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Kapasitas" />
        <x-text-input type="number" min="0" name="kapasitas" value="{{ old('kapasitas', $properti->kapasitas ?? 0) }}" class="w-full" required/>
        <x-input-error :messages="$errors->get('kapasitas')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Gambar (opsional)" />
        <input type="file" name="gambar_properti" accept="image/*" class="mt-1 block w-full text-sm">
        <x-input-error :messages="$errors->get('gambar_properti')" class="mt-2" />
        @if(!empty($properti?->gambar_properti))
            <img src="{{ asset('storage/'.$properti->gambar_properti) }}" alt="Gambar properti" class="mt-2 w-40 h-28 object-cover rounded-lg border">
        @endif
    </div>
</div>
