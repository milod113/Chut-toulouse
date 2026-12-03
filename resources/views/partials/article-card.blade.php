<a href="{{ route('articles.show', $article) }}" class="news-card">
    <span class="news-card__media"><img src="{{ asset($article->image ?? 'images/news-1.svg') }}" alt="" loading="lazy"></span>
    <span class="news-card__body">
        <span class="news-card__meta">{{ $article->localized('category') }} · {{ $article->published_at?->translatedFormat('d F Y') }}</span>
        <span class="news-card__title">{{ $article->localized('title') }}</span>
    </span>
</a>
