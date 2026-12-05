<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Artikel - {{ $companyProfile?->name ?? 'EnyaShoeCare' }}</title>@vite(['resources/css/services.css'])</head>
<body>
    <nav><a class="logo" href="{{ route('home') }}">{{ $companyProfile?->name ?? 'EnyaShoeCare' }}</a><ul><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services.index') }}">Layanan</a></li><li><a href="{{ route('articles.index') }}">Artikel</a></li><li><a href="{{ route('galleries.index') }}">Galeri</a></li><li><a href="{{ route('about') }}">Tentang Kami</a></li><li><a href="{{ route('contact') }}">Kontak</a></li></ul></nav>
    <main class="container">
        <div class="section-title"><h2>Artikel & Tips Perawatan</h2><p>Informasi perawatan sepatu dari EnyaShoeCare.</p></div>
        <div class="services">
            @forelse ($articles as $article)
                <article class="card">
                    <img src="{{ $article->thumbnail ? app(\App\Support\PublicImageStorage::class)->url($article->thumbnail) : asset('images/services/deep-clean.jpg') }}" alt="{{ $article->title }}" loading="lazy">
                    <div class="card-body"><span class="category">{{ $article->category }}</span><h3>{{ $article->title }}</h3><p class="description">{{ $article->excerpt }}</p><p class="duration">{{ $article->published_at?->format('d M Y') }}</p><a class="btn" href="{{ route('articles.show', $article->slug) }}">Baca artikel</a></div>
                </article>
            @empty
                <p class="content-page">Belum ada artikel yang dipublikasikan.</p>
            @endforelse
        </div>
        {{ $articles->links() }}
    </main>
    @include('partials.public-footer', ['companyProfile' => $companyProfile])
</body>
</html>
