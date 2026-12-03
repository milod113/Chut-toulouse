@foreach (\App\Models\Practitioner::CATEGORIES as $category => $heading)
    @if (($group = $people->where('category', $category))->isNotEmpty())
        <h4 class="staff__heading">{{ __($heading) }}</h4>
        <ul class="staff">
            @foreach ($group as $person)
                @include('partials.person', ['person' => $person])
            @endforeach
        </ul>
    @endif
@endforeach
