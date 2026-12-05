<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Galeri Before-After - {{ $companyProfile?->name ?? 'EnyaShoeCare' }}</title>@vite(['resources/css/services.css'])</head>
<body>
    <nav><a class="logo" href="{{ route('home') }}">{{ $companyProfile?->name ?? 'EnyaShoeCare' }}</a><ul><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services.index') }}">Layanan</a></li><li><a href="{{ route('articles.index') }}">Artikel</a></li><li><a href="{{ route('galleries.index') }}">Galeri</a></li><li><a href="{{ route('about') }}">Tentang Kami</a></li><li><a href="{{ route('contact') }}">Kontak</a></li></ul></nav>
    <main class="container">
        <div class="section-title"><h2>Galeri Before & After</h2><p>Contoh visual kategori perawatan. Gambar bertanda ilustrasi bukan dokumentasi hasil pekerjaan nyata EnyaShoeCare.</p></div>
        <div class="services">
            @forelse ($galleries as $gallery)
                <article class="card">
                    <div style="display:grid;grid-template-columns:1fr 1fr">
                        <figure><img src="{{ $gallery->beforeImageUrl() }}" alt="Ilustrasi before: {{ $gallery->title }}" loading="lazy"><figcaption style="padding:8px;text-align:center">Before (Ilustrasi)</figcaption></figure>
                        <figure><img src="{{ $gallery->afterImageUrl() }}" alt="Ilustrasi after: {{ $gallery->title }}" loading="lazy"><figcaption style="padding:8px;text-align:center">After (Ilustrasi)</figcaption></figure>
                    </div>
                    <div class="card-body"><span class="category">{{ $gallery->category }}</span><h3>{{ $gallery->title }}</h3><p class="description">{{ $gallery->description }}</p><p class="duration">{{ $gallery->documented_at?->format('d M Y') }}</p></div>
                </article>
            @empty
                <p class="content-page">Belum ada galeri ilustrasi yang dipublikasikan.</p>
            @endforelse
        </div>
        {{ $galleries->links() }}
    </main>
    @include('partials.public-footer', ['companyProfile' => $companyProfile])
</body>
</html>
