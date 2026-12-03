{{-- Liste de guides à télécharger. Attend $guides (collection de PatientGuide). --}}
<ul class="guides">
    @foreach ($guides as $guide)
        <li class="guide">
            <div>
                <p class="guide__type">{{ __($guide->type) }}</p>
                <h3 dir="auto">{{ $guide->localized('title') }}</h3>
                @if ($guide->localized('description'))
                    <p dir="auto">{{ $guide->localized('description') }}</p>
                @endif
            </div>
            <div class="guide__files">
                @foreach ($guide->downloads() as $download)
                    <a href="{{ $download['url'] }}" class="guide__file" target="_blank" rel="noopener">
                        <x-icon name="document" :size="20" />
                        <span>PDF <span lang="{{ $download['lang'] }}">{{ $download['lang'] === 'ar' ? 'العربية' : 'Français' }}</span>
                            @if ($download['size'])<small dir="ltr">{{ $download['size'] }}</small>@endif
                        </span>
                    </a>
                @endforeach
            </div>
        </li>
    @endforeach
</ul>
