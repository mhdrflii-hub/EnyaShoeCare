<footer>
    <p>© {{ date('Y') }} {{ $companyProfile?->name ?? 'EnyaShoeCare' }}</p>
    @if ($companyProfile?->social_links)
        <p>
            @foreach ($companyProfile->social_links as $network => $url)
                @if ($url)
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ ucfirst($network) }}</a>
                @endif
            @endforeach
        </p>
    @endif
</footer>
