<form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($service)
        @method('PUT')
    @endisset
    <div class="admin-form-grid">
        <div class="admin-field">
            <label for="name">Nama layanan</label>
            <input class="admin-input" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" maxlength="255" required>
        </div>
        <div class="admin-field">
            <label for="category">Kategori</label>
            <select class="admin-select" id="category" name="category" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $service->category ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-field">
            <label for="price">Harga (Rp)</label>
            <input class="admin-input" id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $service->price ?? '') }}" required>
        </div>
        <div class="admin-field">
            <label for="duration">Estimasi pengerjaan</label>
            <input class="admin-input" id="duration" name="duration" value="{{ old('duration', $service->duration ?? '') }}" placeholder="Contoh: 2-3 Hari" maxlength="100" required>
        </div>
        <div class="admin-field">
            <label for="status">Status ketersediaan</label>
            <select class="admin-select" id="status" name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $service->status ?? 'Tersedia') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-field">
            <label for="image">Foto layanan</label>
            <input class="admin-input" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#service-image-preview">
            <span class="admin-help">JPG, PNG, atau WebP; maksimal 2 MB. Opsional saat layanan baru.</span>
        </div>
        <div class="admin-field full">
            <div class="admin-preview">
                <img id="service-image-preview" src="{{ isset($service) ? $service->imageUrl() : asset('images/services/deep-clean.jpg') }}" alt="Preview foto layanan">
            </div>
        </div>
        <div class="admin-field full">
            <label for="description">Deskripsi</label>
            <textarea class="admin-textarea" id="description" name="description" maxlength="5000" required>{{ old('description', $service->description ?? '') }}</textarea>
        </div>
    </div>
    <div class="admin-form-actions">
        <button class="admin-button" type="submit">{{ isset($service) ? 'Simpan perubahan' : 'Simpan layanan' }}</button>
        <a class="admin-button secondary" href="{{ route('admin.services.index') }}">Batal</a>
    </div>
</form>
