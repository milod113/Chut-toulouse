<li class="person">
    @if ($person->photo)
        <img src="{{ asset('storage/'.$person->photo) }}" alt="" width="56" height="56" loading="lazy">
    @else
        <span class="person__initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($person->first_name, 0, 1).mb_substr($person->last_name, 0, 1)) }}</span>
    @endif
    <span class="person__text">
        <strong>{{ $person->full_name }}</strong>
        @if ($role = $person->displayRole())
            <span>{{ $role }}</span>
        @endif
    </span>
</li>
