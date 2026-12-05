<form action="{{ isset($gallery) ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($gallery) @method('PUT') @endisset
    <div class="admin-form-grid">
        <div class="admin-field"><label for="title">Judul galeri</label><input class="admin-input" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}" maxlength="255" required></div>
        <div class="admin-field"><label for="category">Kategori perawatan</label><input class="admin-input" id="category" name="category" value="{{ old('category', $gallery->category ?? '') }}" maxlength="100" required></div>
        <div class="admin-field"><label for="documented_at">Tanggal dokumentasi</label><input class="admin-input" id="documented_at" name="documented_at" type="date" value="{{ old('documented_at', isset($gallery) ? $gallery->documented_at?->format('Y-m-d') : '') }}"></div>
        <div class="admin-field"><label for="status">Status publikasi</label><select class="admin-select" id="status" name="status" required><option value="draft" @selected(old('status', $gallery->status ?? 'draft') === 'draft')>Draft</option><option value="published" @selected(old('status', $gallery->status ?? '') === 'published')>Published</option></select></div>
        <div class="admin-field"><label for="before_image">Foto before {{ isset($gallery) ? '(opsional untuk mengganti)' : '' }}</label><input class="admin-input" id="before_image" name="before_image" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#gallery-before-preview" @required(!isset($gallery))></div>
        <div class="admin-field"><label for="after_image">Foto after {{ isset($gallery) ? '(opsional untuk mengganti)' : '' }}</label><input class="admin-input" id="after_image" name="after_image" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#gallery-after-preview" @required(!isset($gallery))></div>
        <div class="admin-field"><div class="admin-preview"><img id="gallery-before-preview" src="{{ isset($gallery) ? $gallery->beforeImageUrl() : asset('images/services/deep-clean.jpg') }}" alt="Preview foto before"><img id="gallery-after-preview" src="{{ isset($gallery) ? $gallery->afterImageUrl() : asset('images/services/deep-clean.jpg') }}" alt="Preview foto after"></div><span class="admin-help">Maksimal 4 MB per foto. Jangan gunakan ilustrasi sebagai dokumentasi hasil pekerjaan.</span></div>
        <div class="admin-field full"><label for="description">Keterangan</label><textarea class="admin-textarea" id="description" name="description" maxlength="3000">{{ old('description', $gallery->description ?? '') }}</textarea></div>
    </div>
    <div class="admin-form-actions"><button class="admin-button" type="submit">{{ isset($gallery) ? 'Simpan perubahan' : 'Simpan dokumentasi' }}</button><a class="admin-button secondary" href="{{ route('admin.galleries.index') }}">Batal</a></div>
</form>
