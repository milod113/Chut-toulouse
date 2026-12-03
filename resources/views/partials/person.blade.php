<li class="person">
    @if ($person->photo)
        <img src="{{ asset('storage/'.$person->photo) }}" alt="" width="56" height="56" loading="lazy">
    @endif
    <span>
        <strong>{{ $person->full_name }}</strong>
        @if ($role = $person->localized('role') ?: __((string) $person->specialty))
            <span>{{ $role }}</span>
        @endif
    </span>
</li>
