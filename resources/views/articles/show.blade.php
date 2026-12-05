<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $article->title }} - {{ $companyProfile?->name ?? 'EnyaShoeCare' }}</title>@vite(['resources/css/services.css'])</head>
<body>
    <nav><a class="logo" href="{{ route('home') }}">{{ $companyProfile?->name ?? 'EnyaShoeCare' }}</a><a href="{{ route('articles.index') }}" style="color:white;text-decoration:none">← Kembali ke artikel</a></nav>
    <main class="container">
        <article class="content-page" style="max-width:900px;margin:auto;text-align:left">
            <img src="{{ $article->thumbnail ? app(\App\Support\PublicImageStorage::class)->url($article->thumbnail) : asset('images/services/deep-clean.jpg') }}" alt="{{ $article->title }}" style="width:100%;max-height:420px;object-fit:cover;border-radius:12px">
            <span class="category" style="margin-top:24px">{{ $article->category }}</span>
            <h1>{{ $article->title }}</h1>
            <p>{{ $article->excerpt }}</p>
            <p style="white-space:pre-line">{{ $article->content }}</p>
            <p class="duration">{{ $article->published_at?->format('d M Y') }}</p>
        </article>
    </main>
    @include('partials.public-footer', ['companyProfile' => $companyProfile])
</body>
</html>
