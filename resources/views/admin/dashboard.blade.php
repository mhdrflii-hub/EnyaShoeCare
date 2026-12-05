@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan pengelolaan konten EnyaShoeCare.</p>
        </div>
    </div>

    <section class="admin-stats" aria-label="Ringkasan data">
        <article class="admin-stat"><div class="admin-stat-label">Total layanan</div><div class="admin-stat-value">{{ $serviceCount }}</div><div class="admin-stat-note">{{ $availableServiceCount }} tersedia · {{ $unavailableServiceCount }} tidak tersedia</div></article>
        <article class="admin-stat"><div class="admin-stat-label">Artikel</div><div class="admin-stat-value">{{ $articleCount }}</div><div class="admin-stat-note">Termasuk draft dan published</div></article>
        <article class="admin-stat"><div class="admin-stat-label">Galeri</div><div class="admin-stat-value">{{ $galleryCount }}</div><div class="admin-stat-note">Data before-after, termasuk ilustrasi</div></article>
        <article class="admin-stat"><div class="admin-stat-label">Profil perusahaan</div><div class="admin-stat-value">{{ $profileCount }}</div><div class="admin-stat-note">Termasuk profil nonaktif</div></article>
        <article class="admin-stat"><div class="admin-stat-label">Layanan tersedia</div><div class="admin-stat-value">{{ $availableServiceCount }}</div><div class="admin-stat-note">Dapat dilihat pengunjung</div></article>
        <article class="admin-stat"><div class="admin-stat-label">Layanan tidak tersedia</div><div class="admin-stat-value">{{ $unavailableServiceCount }}</div><div class="admin-stat-note">Status dikelola dari layanan</div></article>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-heading"><h2>Akses cepat</h2></div>
        <div class="admin-panel-body admin-shortcuts">
            <a class="admin-button" href="{{ route('admin.services.create') }}">+ Tambah layanan</a>
            <a class="admin-button" href="{{ route('admin.articles.create') }}">+ Tulis artikel</a>
            <a class="admin-button secondary" href="{{ route('admin.company-profiles.index') }}">Kelola profil</a>
            <a class="admin-button secondary" href="{{ route('admin.reports.services') }}">Lihat laporan</a>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-heading">
            <h2>Layanan terbaru</h2>
            <a href="{{ route('admin.services.index') }}" style="color:#0788aa;text-decoration:none;font-size:13px">Semua layanan →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Nama layanan</th><th>Kategori</th><th>Harga</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentServices as $service)
                        <tr>
                            <td><strong>{{ $service->name }}</strong></td>
                            <td>{{ $service->category }}</td>
                            <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td><span class="admin-badge {{ $service->status === 'Tersedia' ? '' : 'muted' }}">{{ $service->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty" colspan="4">Belum ada layanan. Tambahkan layanan pertama untuk memulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
