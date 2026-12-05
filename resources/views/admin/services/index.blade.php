@extends('admin.layout')

@section('title', 'Kelola Layanan')

@section('content')
    <div class="admin-page-heading">
        <div><h1>Kelola Layanan</h1><p>Atur katalog layanan, harga, foto, dan ketersediaan.</p></div>
        <div class="admin-shortcuts">
            <a class="admin-button secondary" href="{{ route('admin.reports.services', request()->query()) }}">Preview laporan</a>
            <a class="admin-button secondary" href="{{ route('admin.reports.services.download', request()->query()) }}">Download PDF</a>
            <a class="admin-button" href="{{ route('admin.services.create') }}">+ Tambah layanan</a>
        </div>
    </div>
    <section class="admin-panel">
        <form class="admin-filter" method="GET" action="{{ route('admin.services.index') }}">
            <input class="admin-input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan" aria-label="Cari nama layanan">
            <select class="admin-select" name="category" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <select class="admin-select" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="admin-button" type="submit">Terapkan</button>
            <a class="admin-button secondary" href="{{ route('admin.services.index') }}">Reset</a>
        </form>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>No.</th><th>Foto</th><th>Nama layanan</th><th>Kategori</th><th>Harga</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $services->firstItem() + $loop->index }}</td>
                            <td><img class="admin-image-thumb" src="{{ $service->imageUrl() }}" alt="{{ $service->name }}"></td>
                            <td><strong>{{ $service->name }}</strong></td>
                            <td>{{ $service->category }}</td>
                            <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td>{{ $service->duration }}</td>
                            <td><span class="admin-badge {{ $service->status === 'Tersedia' ? '' : 'muted' }}">{{ $service->status }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-button warning" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ $service->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty" colspan="8">Tidak ada layanan yang cocok dengan pencarian ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $services->links() }}</div>
    </section>
@endsection
