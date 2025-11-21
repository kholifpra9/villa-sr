<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100">
                Detail Reservasi #{{ $reservasi->id }}
            </h2>
            <div class="text-sm text-slate-500">
                Dibuat: {{ $reservasi->created_at->format('d M Y H:i') }}
            </div>
        </div>

        <a href="{{ route('tamu.riwayat.index') ?? route('katalog.index') }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-700">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Kembali
        </a>

        <a href="{{ route('tamu.riwayat.invoice', $reservasi) }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-slate-800 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9V4h12v5" />
                <rect x="6" y="9" width="12" height="11" rx="2" />
                <path d="M9 13h6m-6 3h3" />
            </svg>
            Cetak Invoice
        </a>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <x-alert.success class="mb-2">{{ session('success') }}</x-alert.success>
            @endif

            @if($errors->any())
                <x-alert.danger class="mb-2">
                    <ul class="list-disc list-inside text-xs">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </x-alert.danger>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- Card Rincian Reservasi --}}
                <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 font-semibold">Rincian</div>
                    <div class="p-4 grid sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-slate-500">Nama Tamu</div>
                            <div class="font-medium">
                                {{ $reservasi->nama_tamu_display }}
                            </div>
                            <div class="text-[11px] text-slate-500">
                                Email: {{ $reservasi->user->email }}
                            </div>
                        </div>

                        <div>
                            <div class="text-slate-500">Properti</div>
                            <div class="font-medium">
                                {{ $reservasi->properti->nama_properti }} ({{ $reservasi->properti->kode_properti }})
                            </div>
                            <div class="text-xs text-slate-500">
                                Weekday: Rp{{ number_format($reservasi->properti->tarif_weekday,0,',','.') }} •
                                Weekend: Rp{{ number_format($reservasi->properti->tarif_weekend,0,',','.') }}
                            </div>
                        </div>

                        <div>
                            <div class="text-slate-500">Check-in / Check-out</div>
                            <div class="font-medium">
                                {{ $reservasi->tgl_checkin->format('d M Y') }} → {{ $reservasi->tgl_checkout->format('d M Y') }}
                            </div>
                        </div>
                        <div>
                            <div class="text-slate-500">Tamu / Malam</div>
                            <div class="font-medium">{{ $reservasi->jumlah_tamu }} / {{ $reservasi->jumlah_malam }}</div>
                        </div>

                        {{-- Ringkasan Tagihan --}}
                        <div class="sm:col-span-2 mt-3 border-t border-dashed border-slate-200 pt-3">
                            <div class="text-slate-500 mb-2">Ringkasan Tagihan</div>
                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <span>Sewa Properti ({{ $reservasi->jumlah_malam }} malam)</span>
                                    <span class="font-medium">
                                        Rp{{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                                    </span>
                                </div>

                                @forelse($reservasi->layananDipesan as $ld)
                                    <div class="flex items-center justify-between">
                                        <span>
                                            {{ $ld->layananTambahan->nama_layanan }}
                                            ({{ $ld->jumlah }} ×
                                            Rp{{ number_format($ld->layananTambahan->tarif_layanan,0,',','.') }})
                                        </span>
                                        <span class="font-medium">
                                            Rp{{ number_format($ld->total_harga,0,',','.') }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="flex items-center justify-between text-slate-500">
                                        <span>Layanan tambahan</span>
                                        <span>—</span>
                                    </div>
                                @endforelse

                                <div class="flex items-center justify-between pt-2 mt-2 border-t border-slate-200 font-semibold">
                                    <span>Total Tagihan</span>
                                    <span class="text-base">
                                        Rp{{ number_format($reservasi->pembayaran->total_bayar ?? $reservasi->total_tagihan, 0, ',', '.') }}
                                    </span>
                                </div>

                                @php
                                    $pembayaran = $reservasi->pembayaran;
                                    $isDpMethod = $pembayaran && in_array($pembayaran->metode, ['bayar_dp_ditempat','transfer_dp']);
                                @endphp

                                @if($isDpMethod)
                                    <div class="mt-2 rounded-lg bg-amber-50 border border-amber-100 px-3 py-2 text-[11px] text-amber-800">
                                        Pembayaran dilakukan dengan <span class="font-semibold">metode DP (50%)</span>.<br>
                                        Nominal DP: <span class="font-semibold">
                                            Rp{{ number_format($pembayaran->nominal_dp, 0, ',', '.') }}
                                        </span><br>
                                        Sisa yang harus dibayar saat pelunasan:
                                        <span class="font-semibold">
                                            Rp{{ number_format($pembayaran->nominal_pelunasan, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Status Reservasi --}}
                                @php
                                    $statusMap = [
                                        'pending'    => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','text'=>'Pending','icon'=>"<path d='M12 8v4m0 4h.01'/>"],
                                        'confirmed'  => ['bg'=>'bg-blue-50','fg'=>'text-blue-700','ring'=>'ring-blue-200','text'=>'Confirmed','icon'=>"<path d='M20 6L9 17l-5-5'/>"],
                                        'checkin'    => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','text'=>'Check-in','icon'=>"<path d='M9 12h9m0 0-3-3m3 3-3 3'/>"],
                                        'selesai'    => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','text'=>'Selesai','icon'=>"<path d='M5 13l4 4L19 7'/>"],
                                        'dibatalkan' => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','text'=>'Dibatalkan','icon'=>"<path d='M6 6l12 12M6 18L18 6'/>"],
                                    ];
                                    $sr = $statusMap[$reservasi->status] ?? $statusMap['pending'];
                                @endphp

                                <div class="flex items-center gap-2 pt-4 mt-4 border-t border-dashed border-slate-200">
                                    <span class="text-slate-500 text-xs">Status Reservasi</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $sr['bg'] }} {{ $sr['fg'] }} {{ $sr['ring'] }}">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            {!! $sr['icon'] !!}
                                        </svg>
                                        {{ $sr['text'] }}
                                    </span>

                                    @if($reservasi->canCancel())
                                        <form method="POST"
                                            action="{{ route('tamu.riwayat.cancel', $reservasi) }}"
                                            onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                class="inline-flex items-center gap-1.5 h-8 rounded-lg bg-rose-600 px-3 text-xs font-semibold text-white hover:bg-rose-700">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M6 6l12 12M6 18L18 6"/>
                                                </svg>
                                                Batalkan Reservasi
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Pembayaran (versi tamu) --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <span class="font-semibold">Pembayaran</span>

                        @php
                            $currentStatusBayar = $reservasi->status_bayar;

                            $payMap = [
                                'belum_bayar'   => ['bg'=>'bg-slate-100','fg'=>'text-slate-700','ring'=>'ring-slate-200','text'=>'Belum Bayar','icon'=>"<circle cx='12' cy='12' r='2'/>"],
                                'menunggu'      => ['bg'=>'bg-amber-50','fg'=>'text-amber-700','ring'=>'ring-amber-200','text'=>'Menunggu Verifikasi','icon'=>"<path d='M12 8v4m0 4h.01'/>"],
                                'terverifikasi' => ['bg'=>'bg-emerald-50','fg'=>'text-emerald-700','ring'=>'ring-emerald-200','text'=>'Terverifikasi','icon'=>"<path d='M20 6L9 17l-5-5'/>"],
                                'ditolak'       => ['bg'=>'bg-rose-50','fg'=>'text-rose-700','ring'=>'ring-rose-200','text'=>'Ditolak','icon'=>"<path d='M6 6l12 12M6 18L18 6'/>"],
                            ];
                            $pb = $payMap[$currentStatusBayar] ?? $payMap['belum_bayar'];
                        @endphp

                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $pb['bg'] }} {{ $pb['fg'] }} {{ $pb['ring'] }}">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $pb['icon'] !!}</svg>
                            {{ $pb['text'] }}
                        </span>
                    </div>

                    @php
                        $pembayaran = $reservasi->pembayaran;
                        $isOnSiteMethod = $pembayaran
                            ? in_array($pembayaran->metode, ['bayar_lunas_ditempat', 'bayar_dp_ditempat'])
                            : false;
                        $isDpMethod = $pembayaran && $pembayaran->isDpMethod();
                        $pelunasan   = $pembayaran?->pelunasan;

                        // WhatsApp resepsionis
                        $waNumber = '6285723100499';
                        $waMessage = "Halo, saya ingin menanyakan kelanjutan reservasi di Sindang Restu.\n\n"
                                    ."ID Reservasi: #{$reservasi->id}\n"
                                    ."Nama: {$reservasi->nama_tamu_display}\n"
                                    ."Email: {$reservasi->user->email}\n"
                                    ."Properti: {$reservasi->properti->nama_properti} ({$reservasi->properti->kode_properti})\n"
                                    ."Check-in: ".$reservasi->tgl_checkin->format('d-m-Y')."\n"
                                    ."Check-out: ".$reservasi->tgl_checkout->format('d-m-Y');
                        $encodedMessage = urlencode($waMessage);
                        $waLink = "https://wa.me/{$waNumber}?text={$encodedMessage}";
                    @endphp

                    <div class="p-4 text-sm space-y-3">
                        @if($pembayaran)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Total Bayar</span>
                                <span class="font-semibold">
                                    Rp{{ number_format($pembayaran->total_bayar,0,',','.') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Tanggal Bayar</span>
                                <span class="font-medium">
                                    {{ $pembayaran->tgl_bayar?->format('d M Y') ?? 'Belum diinput' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Metode</span>
                                <span class="font-medium">
                                    {{ $pembayaran->metode
                                        ? ucwords(str_replace('_',' ', $pembayaran->metode))
                                        : '—' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Status Lunas</span>
                                <span class="font-medium">
                                    {{ ucfirst(str_replace('_',' ', $pembayaran->status_lunas)) }}
                                </span>
                            </div>

                            @if($isDpMethod)
                                <div class="mt-2 rounded-lg bg-amber-50 border border-amber-100 px-3 py-2 text-[11px] text-amber-800">
                                    Pembayaran ini adalah <span class="font-semibold">DP 50%</span> dari total tagihan.<br>
                                    Nominal DP: <span class="font-semibold">
                                        Rp{{ number_format($pembayaran->nominal_dp, 0, ',', '.') }}
                                    </span><br>
                                    Sisa pelunasan: <span class="font-semibold">
                                        Rp{{ number_format($pembayaran->nominal_pelunasan, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                            @if($isDpMethod && ! $pelunasan)
                                <div class="mt-2 rounded-lg bg-sky-50 border border-sky-100 px-3 py-2 text-[11px] text-sky-800">
                                    <span class="font-semibold">Catatan pelunasan:</span><br>
                                    Pelunasan sisa pembayaran <span class="font-semibold">hanya dapat dilakukan melalui staf resepsionis</span>.
                                    Silakan datang ke resepsionis saat check-in / sebelum check-out untuk proses pelunasan.
                                    Jika pelunasan dilakukan via transfer, bukti transfer akan dicatat oleh resepsionis.
                                </div>
                            @endif
                            @if($pelunasan)
                                <div class="mt-3 rounded-lg bg-emerald-50 border border-emerald-100 px-3 py-2 text-[11px] text-emerald-800 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-emerald-900">Rincian Pelunasan</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold">
                                            {{ $pelunasan->metode === 'bayar_sisa_ditempat' ? 'Bayar Sisa di Tempat' : 'Transfer Sisa' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span>Tanggal Pelunasan</span>
                                        <span class="font-medium">
                                            {{ $pelunasan->tgl_pelunasan?->format('d M Y') ?? '—' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span>Nominal Pelunasan</span>
                                        <span class="font-semibold">
                                            Rp{{ number_format($pelunasan->bayar_sisa, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    @if($pelunasan->bukti_pelunasan)
                                        <div class="pt-2 mt-1 border-t border-dashed border-emerald-100">
                                            <div class="mb-1">Bukti Pelunasan</div>

                                            <div x-data="{openPelunasan:false}" class="inline-block">
                                                <button type="button"
                                                        @click="openPelunasan=true"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-emerald-800 hover:bg-emerald-50">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M4 16l4-4 4 4 4-4 4 4"/>
                                                    </svg>
                                                    Lihat Bukti Pelunasan
                                                </button>

                                                <div x-show="openPelunasan" x-transition.opacity class="fixed inset-0 z-50 bg-black/40"></div>

                                                <div x-show="openPelunasan" x-transition
                                                    class="fixed inset-0 z-50 flex items-center justify-center p-4">
                                                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-xl max-w-2xl w-full overflow-hidden">
                                                        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-800">
                                                            <div class="font-semibold">Bukti Pelunasan</div>
                                                            <button @click="openPelunasan=false"
                                                                    class="h-8 w-8 inline-flex items-center justify-center rounded-md hover:bg-slate-100 dark:hover:bg-slate-800"
                                                                    aria-label="Close">
                                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <div class="p-4">
                                                            <img src="{{ Storage::url($pelunasan->bukti_pelunasan) }}"
                                                                alt="Bukti Pelunasan"
                                                                class="rounded-lg max-h-[70vh] mx-auto">
                                                            <div class="mt-3 text-right">
                                                                <a href="{{ Storage::url($pelunasan->bukti_pelunasan) }}"
                                                                target="_blank"
                                                                class="text-sm underline">
                                                                    Buka di tab baru
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <p class="mt-2 text-[10px] text-emerald-700">
                                                Pelunasan ini sudah dicatat oleh staf resepsionis
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- Bukti Pembayaran + Upload untuk TAMU --}}
                            <div class="pt-3 mt-2 border-t border-dashed border-slate-200 space-y-2">
                                <div class="text-slate-500 mb-1">Bukti Pembayaran</div>

                                @if($isOnSiteMethod)
                                    <div class="text-[11px] text-slate-500">
                                        Metode pembayaran di tempat, kamu tidak perlu mengunggah bukti transfer.
                                    </div>
                                @else
                                    @if($pembayaran->bukti_pembayaran)
                                        <div x-data="{open:false}" class="group">
                                            <button type="button"
                                                    @click="open=true"
                                                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-slate-700 hover:bg-slate-50">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M4 16l4-4 4 4 4-4 4 4"/>
                                                </svg>
                                                Lihat Bukti
                                            </button>

                                            <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 bg-black/40"></div>

                                            <div x-show="open" x-transition
                                                 class="fixed inset-0 z-50 flex items-center justify-center p-4">
                                                <div class="bg-white dark:bg-slate-900 rounded-xl shadow-xl max-w-2xl w-full overflow-hidden">
                                                    <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-800">
                                                        <div class="font-semibold">Bukti Pembayaran</div>
                                                        <button @click="open=false"
                                                                class="h-8 w-8 inline-flex items-center justify-center rounded-md hover:bg-slate-100 dark:hover:bg-slate-800"
                                                                aria-label="Close">
                                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="p-4">
                                                        <img src="{{ Storage::url($pembayaran->bukti_pembayaran) }}"
                                                             alt="Bukti Pembayaran"
                                                             class="rounded-lg max-h-[70vh] mx-auto">
                                                        <div class="mt-3 text-right">
                                                            <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}"
                                                               target="_blank"
                                                               class="text-sm underline">
                                                                Buka di tab baru
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-[11px] text-slate-500">
                                            — belum ada bukti pembayaran yang diunggah —
                                        </div>
                                    @endif

                                    {{-- Form upload bukti: hanya untuk tamu, saat status belum_bayar / ditolak --}}
                                    @if(in_array($pembayaran->status_bayar, ['belum_bayar','ditolak']))
                                        <form action="{{ route('tamu.riwayat.upload-bukti', $reservasi) }}"
                                              method="POST"
                                              enctype="multipart/form-data"
                                              class="space-y-2 mt-2">
                                            @csrf
                                            @method('PATCH')

                                            <div class="flex flex-col gap-1">
                                                <label class="text-xs text-slate-500">Unggah Bukti Pembayaran (transfer)</label>
                                                <input type="file"
                                                       name="bukti_pembayaran"
                                                       accept="image/*"
                                                       class="mt-1 block w-full text-xs">
                                            </div>

                                            <button
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-900">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                                                    <path d="M12 4v12m0 0-4-4m4 4 4-4"/>
                                                </svg>
                                                Upload Bukti
                                            </button>
                                        </form>

                                        <p class="text-[11px] text-slate-500 mt-1">
                                            Setelah bukti diunggah, status akan berubah menjadi <strong>menunggu verifikasi</strong>.
                                            Staf resepsionis akan memeriksa pembayaran kamu.
                                        </p>
                                    @endif
                                @endif
                            </div>
                        @else
                            <div class="text-slate-500">Belum ada data pembayaran.</div>
                        @endif

                        {{-- Hubungi resepsionis via WhatsApp --}}
                        <div class="pt-3 mt-3 border-t border-dashed border-slate-200">
                            <p class="text-[11px] text-slate-500 mb-2">
                                Jika kamu membutuhkan bantuan, ingin konfirmasi pembayaran, atau menanyakan kelanjutan reservasi,
                                kamu bisa langsung menghubungi <span class="font-semibold">resepsionis Sindang Restu</span> melalui WhatsApp.
                            </p>

                            <a href="{{ $waLink }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16.8 7.2A5.5 5.5 0 0 0 12 5a5.5 5.5 0 0 0-4.8 8.1L7 17l3.1-.8A5.5 5.5 0 0 0 12 17.5h.1a5.5 5.5 0 0 0 4.7-8.3z"/>
                                    <path d="M10.5 10.5c.2.6.9 1.3 1.5 1.6.3.2.7.3 1 .2l.8-.4c.2-.1.4 0 .5.2l.5.9" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Chat Resepsionis via WhatsApp
                            </a>

                            <div class="mt-1 text-[10px] text-slate-400">
                                Nomor WhatsApp resepsionis: <span class="font-mono">+62 857-2310-0499</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@if(session('download_invoice'))
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            window.open(
                "{{ route('tamu.riwayat.invoice', $reservasi) }}",
                "_blank"
            );
        });
    </script>
@endif