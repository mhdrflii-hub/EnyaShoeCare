@extends('admin.layout')
@section('title', 'Laporan PDF')
@section('content')
    <div class="admin-page-heading"><div><h1>Laporan daftar layanan</h1><p>Pratinjau laporan layanan EnyaShoeCare. Filter yang dipilih berlaku untuk file PDF.</p></div><div class="admin-shortcuts"><button class="admin-button secondary" type="button" onclick="window.print()">Cetak / Preview</button><a class="admin-button" href="{{ route('admin.reports.services.download', $filters) }}">Download PDF</a></div></div>
    <section class="admin-panel">
        <form class="admin-filter" method="GET" action="{{ route('admin.reports.services') }}">
            <input class="admin-input" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama layanan">
            <select class="admin-select" name="category"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>@endforeach</select>
            <select class="admin-select" name="status"><option value="">Semua status</option>@foreach ($statuses as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select>
            <button class="admin-button" type="submit">Terapkan filter</button><a class="admin-button secondary" href="{{ route('admin.reports.services') }}">Reset</a>
        </form>
        <div class="admin-panel-body">
            <h2 style="margin:0 0 5px">{{ $companyProfile?->name ?? 'EnyaShoeCare' }}</h2>
            <p style="margin:0 0 18px;color:#738095">Laporan Daftar Layanan · Dicetak {{ now()->format('d M Y H:i') }}</p>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table"><thead><tr><th>No.</th><th>Nama layanan</th><th>Kategori</th><th>Harga</th><th>Estimasi</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr><td>{{ $loop->iteration }}</td><td><strong>{{ $service->name }}</strong></td><td>{{ $service->category }}</td><td>Rp {{ number_format($service->price, 0, ',', '.') }}</td><td>{{ $service->duration }}</td><td>{{ $service->status }}</td></tr>
                    @empty
                        <tr><td class="admin-empty" colspan="6">Tidak ada layanan sesuai filter.</td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr><th colspan="5" style="text-align:right">Total layanan</th><th>{{ $services->count() }}</th></tr></tfoot>
            </table>
        </div>
    </section>
@endsection
