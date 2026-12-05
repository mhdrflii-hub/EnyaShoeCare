@extends('admin.layout')
@section('title', 'Kelola Artikel')
@section('content')
    <div class="admin-page-heading">
        <div><h1>Kelola Artikel</h1><p>Tulis dan atur publikasi artikel EnyaShoeCare.</p></div>
        <a class="admin-button" href="{{ route('admin.articles.create') }}">+ Tulis artikel</a>
    </div>
    <section class="admin-panel">
        <form class="admin-filter" method="GET" action="{{ route('admin.articles.index') }}">
            <input class="admin-input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul atau kategori">
            <select class="admin-select" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
            </select>
            <button class="admin-button" type="submit">Terapkan</button>
            <a class="admin-button secondary" href="{{ route('admin.articles.index') }}">Reset</a>
        </form>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Slug</th><th>Status</th><th>Publikasi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td><strong>{{ $article->title }}</strong></td><td>{{ $article->category }}</td><td>{{ $article->slug }}</td>
                            <td><span class="admin-badge {{ $article->status === 'published' ? '' : 'muted' }}">{{ ucfirst($article->status) }}</span></td>
                            <td>{{ $article->published_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td><div class="admin-actions">
                                @if ($article->status === 'published' && $article->published_at?->lte(now()))
                                    <a class="admin-button secondary" href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener noreferrer">Lihat</a>
                                @endif
                                <a class="admin-button warning" href="{{ route('admin.articles.edit', $article) }}">Edit</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus artikel {{ $article->title }}?')">@csrf @method('DELETE')<button class="admin-button danger" type="submit">Hapus</button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty" colspan="6">Belum ada artikel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $articles->links() }}</div>
    </section>
@endsection
