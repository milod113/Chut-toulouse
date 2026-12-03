@if ($announcements->isNotEmpty())
    <div class="announcements" role="region" aria-label="{{ __('Annonces') }}">
        @foreach ($announcements as $announcement)
            <div class="announcement announcement--{{ ['Information' => 'info', 'Important' => 'important', 'Urgent' => 'urgent'][$announcement->level] ?? 'info' }}">
                <p class="container">
                    <strong>{{ __($announcement->level) }}</strong>
                    <span dir="auto">{{ $announcement->localized('message') }}</span>
                    @if ($announcement->url)
                        <a href="{{ $announcement->url }}">{{ __('En savoir plus') }}</a>
                    @endif
                </p>
            </div>
        @endforeach
    </div>
@endif
