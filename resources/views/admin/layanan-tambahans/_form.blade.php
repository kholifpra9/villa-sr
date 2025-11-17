@props(['item' => null])

<div class="grid sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <x-input-label value="Nama Layanan" />
        <x-text-input name="nama_layanan" value="{{ old('nama_layanan', $item->nama_layanan ?? '') }}" class="w-full" required maxlength="60"/>
        <x-input-error :messages="$errors->get('nama_layanan')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Tarif Layanan (Rp)" />
        <x-text-input type="number" step="0.01" min="0" name="tarif_layanan" value="{{ old('tarif_layanan', $item->tarif_layanan ?? 0) }}" class="w-full" required/>
        <x-input-error :messages="$errors->get('tarif_layanan')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label value="Deskripsi (opsional)" />
        <x-textarea name="deskripsi" rows="3" class="w-full">{{ old('deskripsi', $item->deskripsi ?? '') }}</x-textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>
</div>
