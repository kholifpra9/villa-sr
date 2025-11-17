<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">Edit Properti</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-900 overflow-hidden shadow-sm rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
                <form action="{{ route('propertis.update', $properti) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf @method('PUT')
                    @include('admin.propertis._form', ['properti' => $properti, 'statusOptions' => $statusOptions, 'tipeOptions' => $tipeOptions])

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('propertis.index') }}" class="px-4 py-2 rounded-xl border">Batal</a>
                        <button class="px-5 py-2.5 rounded-xl bg-[#118EEE] text-white font-semibold hover:bg-[#0D64B8]">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
