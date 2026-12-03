<ul class="people">
    @foreach (config('hopital.figures') ?? [] as $figure)
        <li><strong dir="ltr">{{ $figure['value'] }}</strong><span>{{ app()->isLocale('ar') ? (($figure['label_ar'] ?? null) ?: __($figure['label'])) : $figure['label'] }}</span></li>
    @endforeach
</ul>
