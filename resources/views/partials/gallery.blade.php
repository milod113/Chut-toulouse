{{-- Galerie classée par album. Attend $photos (collection de Photo). --}}
@foreach ($photos->groupBy('album') as $album)
    @if ($showAlbums ?? true)
        <h3 class="album__title" dir="auto">{{ $album->first()->localized('album') }}@if ($album->first()->taken_on) <small>{{ $album->first()->taken_on->translatedFormat('d F Y') }}</small>@endif</h3>
    @endif
    <ul class="gallery">
        @foreach ($album as $photo)
            <li>
                <figure>
                    <a href="{{ asset('storage/'.$photo->image) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/'.$photo->image) }}" alt="{{ $photo->localized('caption') ?: $photo->localized('album') }}" loading="lazy">
                    </a>
                    @if ($photo->localized('caption'))
                        <figcaption dir="auto">{{ $photo->localized('caption') }}</figcaption>
                    @endif
                </figure>
            </li>
        @endforeach
    </ul>
@endforeach
