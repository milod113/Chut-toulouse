{{-- Les pages voisines : les liens de la même colonne du menu, modifiables dans l’administration. --}}
@php($entry = \App\Models\MenuItem::where('location', \App\Models\MenuItem::MAIN)->where('url', $current)->with('parent.children')->first())
@if ($entry?->parent)
    <nav class="section-nav" aria-label="{{ $entry->parent->translated('label') }}">
        <p class="section-nav__title">{{ $entry->parent->translated('label') }}</p>
        <ul>
            @foreach ($entry->parent->children as $link)
                <li><a href="{{ $link->url }}" @if ($link->url === $current) aria-current="page" @endif>{{ $link->translated('label') }}</a></li>
            @endforeach
        </ul>
    </nav>
@endif
