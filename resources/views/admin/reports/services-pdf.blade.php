<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 32px 38px 50px; }
        body { font-family: DejaVu Sans, sans-serif; color: #172033; font-size: 10px; }
        .brand { color: #0788aa; font-size: 17px; font-weight: bold; }
        .muted { color: #657187; }
        h1 { margin: 18px 0 6px; font-size: 19px; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th { background: #e8f4f7; color: #153247; text-align: left; }
        th, td { padding: 8px 7px; border: 1px solid #d5dee7; }
        td.number { text-align: right; }
        tfoot th { background: #f3f6f9; }
        footer { position: fixed; right: 0; bottom: -28px; left: 0; border-top: 1px solid #d5dee7; padding-top: 8px; color: #657187; font-size: 9px; }
    </style>
</head>
<body>
    <div class="brand">{{ $profile?->name ?? 'EnyaShoeCare' }}</div>
    @if ($profile?->address)<div class="muted">{{ $profile->address }}</div>@endif
    <h1>Laporan Daftar Layanan</h1>
    <div class="muted">Tanggal pencetakan: {{ $printedAt->format('d M Y H:i') }}</div>
    <table>
        <thead><tr><th style="width:7%">No.</th><th>Nama layanan</th><th>Kategori</th><th>Harga</th><th>Estimasi pengerjaan</th><th>Status ketersediaan</th></tr></thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $loop->iteration }}</td><td>{{ $service->name }}</td><td>{{ $service->category }}</td>
                    <td class="number">Rp {{ number_format($service->price, 0, ',', '.') }}</td><td>{{ $service->duration }}</td><td>{{ $service->status }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center">Tidak ada layanan yang sesuai dengan filter.</td></tr>
            @endforelse
        </tbody>
        <tfoot><tr><th colspan="5" style="text-align:right">Total layanan</th><th>{{ $services->count() }}</th></tr></tfoot>
    </table>
    <footer>{{ $profile?->name ?? 'EnyaShoeCare' }} · Dokumen internal — {{ $printedAt->format('d M Y') }}</footer>
</body>
</html>
