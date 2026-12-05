@extends('admin.layout')
@section('title', 'Kelola Galeri')
@section('content')
    <div class="admin-page-heading"><div><h1>Kelola galeri</h1><p>Kelola galeri before-after; data ilustrasi diberi label dengan jelas.</p></div><a class="admin-button" href="{{ route('admin.galleries.create') }}">+ Tambah dokumentasi</a></div>
    <section class="admin-panel">
        <form class="admin-filter" method="GET" action="{{ route('admin.galleries.index') }}">
            <input class="admin-input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul galeri">
            <select class="admin-select" name="status"><option value="">Semua status</option><option value="draft" @selected(request('status') === 'draft')>Draft</option><option value="published" @selected(request('status') === 'published')>Published</option></select>
            <button class="admin-button" type="submit">Terapkan</button><a class="admin-button secondary" href="{{ route('admin.galleries.index') }}">Reset</a>
        </form>
        <div class="admin-table-wrap">
            <table class="admin-table"><thead><tr><th>Before / After</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($galleries as $gallery)
                        <tr>
                            <td><div class="admin-preview"><img src="{{ app(\App\Support\PublicImageStorage::class)->url($gallery->before_image) }}" alt="Before: {{ $gallery->title }}"><img src="{{ app(\App\Support\PublicImageStorage::class)->url($gallery->after_image) }}" alt="After: {{ $gallery->title }}"></div></td>
                            <td><strong>{{ $gallery->title }}</strong></td><td>{{ $gallery->category }}</td><td>{{ $gallery->documented_at?->format('d M Y') ?? '—' }}</td><td><span class="admin-badge {{ $gallery->status === 'published' ? '' : 'muted' }}">{{ ucfirst($gallery->status) }}</span></td>
                            <td><div class="admin-actions"><a class="admin-button warning" href="{{ route('admin.galleries.edit', $gallery) }}">Edit</a><form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi {{ $gallery->title }}?')">@csrf @method('DELETE')<button class="admin-button danger" type="submit">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty" colspan="6">Belum ada dokumentasi galeri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $galleries->links() }}</div>
    </section>
@endsection
