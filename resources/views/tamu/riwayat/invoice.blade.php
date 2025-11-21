@php
    $pembayaran = $reservasi->pembayaran;
    $pelunasan  = $pembayaran?->pelunasan;
    $isDpMethod = $pembayaran && (method_exists($pembayaran, 'isDpMethod')
        ? $pembayaran->isDpMethod()
        : in_array($pembayaran->metode, ['bayar_dp_ditempat','transfer_dp']));

    $statusMap = [
        'pending'    => 'Pending',
        'confirmed'  => 'Confirmed',
        'checkin'    => 'Check-in',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusReservasiText = $statusMap[$reservasi->status] ?? 'Pending';

    $payMap = [
        'belum_bayar'   => 'Belum Bayar',
        'menunggu'      => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak'       => 'Ditolak',
    ];
    $statusBayarText = $payMap[$reservasi->status_bayar] ?? 'Belum Bayar';

    $totalTagihan = $pembayaran->total_bayar ?? $reservasi->total_tagihan;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Reservasi #{{ $reservasi->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #111827;
        }
        .container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }
        h1, h2, h3 {
            margin: 0;
            padding: 0;
        }
        .text-muted {
            color: #6b7280;
        }
        .text-small {
            font-size: 10px;
        }
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .border-top {
            border-top: 1px dashed #d1d5db;
        }
        .pt-2 { padding-top: 8px; }
        .pt-3 { padding-top: 12px; }
        .pt-4 { padding-top: 16px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 6px 8px;
            border: 1px solid #e5e7eb;
        }
        th {
            background: #f3f4f6;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            border: 1px solid #d1d5db;
        }
        .footer {
            font-size: 9px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
<div class="container">
    {{-- Header --}}
    <table style="border: none; margin-bottom: 16px;">
        <tr style="border: none;">
            <td style="border: none;">
                <h1 style="font-size: 18px;">Invoice Reservasi</h1>
                <p class="text-small text-muted">
                    Sindang Restu Villa &amp; Glamping<br>
                    Tanggal Cetak: {{ now()->format('d M Y H:i') }}
                </p>
            </td>
            <td style="border: none; text-align: right;">
                <p class="text-small text-muted mb-1">No. Reservasi</p>
                <p style="font-size: 16px; font-weight: bold;">#{{ $reservasi->id }}</p>
            </td>
        </tr>
    </table>

    {{-- Data tamu & reservasi --}}
    <table style="border: none; margin-bottom: 16px;">
        <tr style="border: none;">
            <td style="border: none; vertical-align: top; width: 50%;">
                <h2 style="font-size: 13px; margin-bottom: 4px;">Data Tamu</h2>
                <p class="mb-1" style="font-weight: bold;">{{ $reservasi->nama_tamu_display }}</p>
                <p class="text-small text-muted mb-1">Email: {{ $reservasi->user->email }}</p>
                @if($reservasi->no_hp ?? false)
                    <p class="text-small text-muted mb-1">No. HP: {{ $reservasi->no_hp }}</p>
                @endif
                <p class="text-small text-muted mb-1">
                    Dibuat pada: {{ $reservasi->created_at->format('d M Y H:i') }}
                </p>
            </td>
            <td style="border: none; vertical-align: top; width: 50%;">
                <h2 style="font-size: 13px; margin-bottom: 4px;">Detail Reservasi</h2>
                <p class="mb-1" style="font-weight: bold;">
                    {{ $reservasi->properti->nama_properti }} ({{ $reservasi->properti->kode_properti }})
                </p>
                <p class="text-small text-muted mb-1">
                    Check-in: {{ $reservasi->tgl_checkin->format('d M Y') }}<br>
                    Check-out: {{ $reservasi->tgl_checkout->format('d M Y') }}
                </p>
                <p class="text-small text-muted mb-1">
                    Tamu: {{ $reservasi->jumlah_tamu }}<br>
                    Lama Menginap: {{ $reservasi->jumlah_malam }} malam
                </p>

                <p class="text-small text-muted mb-1">
                    Status Reservasi:
                    <span class="badge">{{ $statusReservasiText }}</span>
                </p>

                @if($pembayaran)
                    <p class="text-small text-muted mb-1">
                        Status Pembayaran:
                        <span class="badge">{{ $statusBayarText }}</span>
                    </p>
                    <p class="text-small text-muted mb-1">
                        Status Lunas:
                        <span class="badge">
                            {{ ucfirst(str_replace('_',' ', $pembayaran->status_lunas)) }}
                        </span>
                    </p>
                @endif
            </td>
        </tr>
    </table>

    {{-- Ringkasan tagihan --}}
    <div class="mb-4">
        <h2 style="font-size: 13px; margin-bottom: 4px;">Ringkasan Tagihan</h2>
        <table>
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sewa Properti ({{ $reservasi->jumlah_malam }} malam)</td>
                    <td class="text-right">
                        Rp{{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </td>
                </tr>

                @forelse($reservasi->layananDipesan as $ld)
                    <tr>
                        <td>
                            {{ $ld->layananTambahan->nama_layanan }}
                            ({{ $ld->jumlah }} ×
                            Rp{{ number_format($ld->layananTambahan->tarif_layanan,0,',','.') }})
                        </td>
                        <td class="text-right">
                            Rp{{ number_format($ld->total_harga,0,',','.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-muted">Layanan tambahan</td>
                        <td class="text-right text-muted">—</td>
                    </tr>
                @endforelse

                <tr>
                    <td class="font-bold">Total Tagihan</td>
                    <td class="text-right font-bold">
                        Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Rincian pembayaran --}}
    @if($pembayaran)
        <div class="mb-4">
            <h2 style="font-size: 13px; margin-bottom: 4px;">Rincian Pembayaran</h2>
            <table style="border: none;">
                <tr style="border: none;">
                    <td style="border: none; vertical-align: top; width: 50%;">
                        <p class="text-small text-muted mb-1">
                            Total Dibayar:
                            <span class="font-bold">
                                Rp{{ number_format($pembayaran->total_bayar,0,',','.') }}
                            </span>
                        </p>
                        <p class="text-small text-muted mb-1">
                            Tanggal Pembayaran:
                            <span class="font-bold">
                                {{ $pembayaran->tgl_bayar?->format('d M Y') ?? 'Belum diinput' }}
                            </span>
                        </p>
                        <p class="text-small text-muted mb-1">
                            Metode:
                            <span class="font-bold">
                                {{ $pembayaran->metode
                                    ? ucwords(str_replace('_',' ', $pembayaran->metode))
                                    : '—' }}
                            </span>
                        </p>
                    </td>
                    <td style="border: none; vertical-align: top; width: 50%;">
                        @if($isDpMethod)
                            <p class="text-small text-muted mb-1">
                                Jenis Pembayaran:
                                <span class="font-bold">DP (50%)</span>
                            </p>
                            <p class="text-small text-muted mb-1">
                                Nominal DP:
                                <span class="font-bold">
                                    Rp{{ number_format($pembayaran->nominal_dp, 0, ',', '.') }}
                                </span>
                            </p>
                            <p class="text-small text-muted mb-1">
                                Sisa yang harus dilunasi:
                                <span class="font-bold">
                                    Rp{{ number_format($pembayaran->nominal_pelunasan, 0, ',', '.') }}
                                </span>
                            </p>
                        @else
                            <p class="text-small text-muted mb-1">
                                Jenis Pembayaran:
                                <span class="font-bold">Lunas</span>
                            </p>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        {{-- Rincian pelunasan jika DP --}}
        @if($isDpMethod)
            <div class="mb-4">
                <h2 style="font-size: 13px; margin-bottom: 4px;">Rincian Pelunasan</h2>

                @if($pelunasan)
                    <p class="text-small text-muted mb-1">
                        Metode Pelunasan:
                        <span class="font-bold">
                            {{ $pelunasan->metode === 'bayar_sisa_ditempat'
                                ? 'Bayar Sisa di Tempat'
                                : 'Transfer Sisa' }}
                        </span>
                    </p>
                    <p class="text-small text-muted mb-1">
                        Tanggal Pelunasan:
                        <span class="font-bold">
                            {{ $pelunasan->tgl_pelunasan?->format('d M Y') ?? '—' }}
                        </span>
                    </p>
                    <p class="text-small text-muted mb-1">
                        Nominal Pelunasan:
                        <span class="font-bold">
                            Rp{{ number_format($pelunasan->bayar_sisa, 0, ',', '.') }}
                        </span>
                    </p>
                @else
                    <p class="text-small text-muted mb-1">
                        Pelunasan belum tercatat dalam sistem. Harap melakukan pelunasan melalui staf resepsionis.
                    </p>
                @endif
            </div>
        @endif
    @else
        <p class="text-small text-muted mb-4">
            Belum ada data pembayaran tercatat pada sistem untuk reservasi ini.
        </p>
    @endif

    {{-- Footer --}}
    <div class="border-top pt-3 footer">
        Invoice ini dibuat secara otomatis oleh sistem Sindang Restu Villa &amp; Glamping.
        Simpan invoice ini sebagai bukti reservasi dan pembayaran.
    </div>
</div>
</body>
</html>
