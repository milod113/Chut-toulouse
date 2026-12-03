<ul class="people">
    @foreach (config('hopital.figures') as $value => $label)
        <li><strong dir="ltr">{{ $value }}</strong><span>{{ __($label) }}</span></li>
    @endforeach
</ul>
