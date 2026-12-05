<form action="{{ isset($profile) ? route('admin.company-profiles.update', $profile) : route('admin.company-profiles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($profile) @method('PUT') @endisset
    <div class="admin-form-grid">
        <div class="admin-field"><label for="name">Nama perusahaan</label><input class="admin-input" id="name" name="name" value="{{ old('name', $profile->name ?? 'EnyaShoeCare') }}" maxlength="255" required></div>
        <div class="admin-field"><label for="tagline">Tagline</label><input class="admin-input" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline ?? '') }}" maxlength="255"></div>
        <div class="admin-field full"><label for="description">Deskripsi</label><textarea class="admin-textarea" id="description" name="description" maxlength="3000">{{ old('description', $profile->description ?? '') }}</textarea></div>
        <div class="admin-field full"><label for="history">Sejarah / informasi usaha</label><textarea class="admin-textarea" id="history" name="history" maxlength="5000">{{ old('history', $profile->history ?? '') }}</textarea></div>
        <div class="admin-field"><label for="vision">Visi</label><textarea class="admin-textarea" id="vision" name="vision" maxlength="2000">{{ old('vision', $profile->vision ?? '') }}</textarea></div>
        <div class="admin-field"><label for="mission">Misi</label><textarea class="admin-textarea" id="mission" name="mission" maxlength="2000">{{ old('mission', $profile->mission ?? '') }}</textarea></div>
        <div class="admin-field full"><label for="address">Alamat</label><textarea class="admin-textarea" id="address" name="address" maxlength="1000">{{ old('address', $profile->address ?? '') }}</textarea></div>
        <div class="admin-field"><label for="whatsapp">Nomor WhatsApp</label><input class="admin-input" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp ?? '') }}" maxlength="30"></div>
        <div class="admin-field"><label for="email">Email</label><input class="admin-input" id="email" name="email" type="email" value="{{ old('email', $profile->email ?? '') }}" maxlength="255"></div>
        <div class="admin-field"><label for="operating_hours">Jam operasional</label><textarea class="admin-textarea" id="operating_hours" name="operating_hours" maxlength="500">{{ old('operating_hours', $profile->operating_hours ?? '') }}</textarea></div>
        <div class="admin-field"><label for="service_area">Area layanan</label><textarea class="admin-textarea" id="service_area" name="service_area" maxlength="500">{{ old('service_area', $profile->service_area ?? '') }}</textarea></div>
        @foreach (['instagram' => 'Instagram URL', 'facebook' => 'Facebook URL', 'tiktok' => 'TikTok URL'] as $network => $label)
            <div class="admin-field"><label for="social_{{ $network }}">{{ $label }}</label><input class="admin-input" id="social_{{ $network }}" name="social_links[{{ $network }}]" type="url" value="{{ old('social_links.'.$network, $profile->social_links[$network] ?? '') }}" maxlength="500"></div>
        @endforeach
        <div class="admin-field"><label for="image">Gambar profil (opsional)</label><input class="admin-input" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview-target="#profile-image-preview"></div>
        @if (isset($profile) && $profile->image)
            <div class="admin-field"><div class="admin-preview"><img id="profile-image-preview" src="{{ $profile->imageUrl() }}" alt="Preview gambar profil"></div></div>
        @else
            <div class="admin-field"><div class="admin-preview"><img id="profile-image-preview" src="{{ asset('images/services/deep-clean.jpg') }}" alt="Preview gambar profil"></div></div>
        @endif
        <div class="admin-field full">
            <input type="hidden" name="is_active" value="0">
            <label class="admin-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $profile->is_active ?? !$hasActiveProfile))> Jadikan profil aktif di website publik</label>
        </div>
    </div>
    <div class="admin-form-actions"><button class="admin-button" type="submit">{{ isset($profile) ? 'Simpan perubahan' : 'Simpan profil' }}</button><a class="admin-button secondary" href="{{ route('admin.company-profiles.index') }}">Batal</a></div>
</form>
