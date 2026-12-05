<form action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($article) @method('PUT') @endisset
    <div class="admin-form-grid">
        <div class="admin-field"><label for="title">Judul</label><input class="admin-input" id="title" name="title" value="{{ old('title', $article->title ?? '') }}" maxlength="255" required></div>
        <div class="admin-field"><label for="slug">Slug (opsional, dibuat otomatis jika kosong)</label><input class="admin-input" id="slug" name="slug" value="{{ old('slug', $article->slug ?? '') }}" maxlength="255"></div>
        <div class="admin-field"><label for="category">Kategori</label><input class="admin-input" id="category" name="category" value="{{ old('category', $article->category ?? '') }}" maxlength="100" required></div>
        <div class="admin-field"><label for="status">Status</label><select class="admin-select" id="status" name="status" required><option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option><option value="published" @selected(old('status', $article->status ?? '') === 'published')>Published</option></select></div>
        <div class="admin-field"><label for="published_at">Tanggal publikasi</label><input class="admin-input" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', isset($article) ? $article->published_at?->format('Y-m-d\TH:i') : '') }}"><span class="admin-help">Wajib diisi untuk status Published; tanggal mendatang belum tampil publik.</span></div>
        <div class="admin-field"><label for="thumbnail">Thumbnail</label><input class="admin-input" id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#article-thumbnail-preview"><span class="admin-help">JPG, PNG, atau WebP; maksimal 2 MB.</span></div>
        <div class="admin-field full"><div class="admin-preview"><img id="article-thumbnail-preview" src="{{ isset($article) && $article->thumbnail ? app(\App\Support\PublicImageStorage::class)->url($article->thumbnail) : asset('images/services/deep-clean.jpg') }}" alt="Preview thumbnail artikel"></div></div>
        <div class="admin-field full"><label for="excerpt">Ringkasan</label><textarea class="admin-textarea" id="excerpt" name="excerpt" maxlength="1000" required>{{ old('excerpt', $article->excerpt ?? '') }}</textarea></div>
        <div class="admin-field full"><label for="content">Isi artikel</label><textarea class="admin-textarea" id="content" name="content" maxlength="30000" required>{{ old('content', $article->content ?? '') }}</textarea><span class="admin-help">Teks ditampilkan sebagai teks biasa; HTML tidak dijalankan.</span></div>
    </div>
    <div class="admin-form-actions"><button class="admin-button" type="submit">{{ isset($article) ? 'Simpan perubahan' : 'Simpan artikel' }}</button><a class="admin-button secondary" href="{{ route('admin.articles.index') }}">Batal</a></div>
</form>
